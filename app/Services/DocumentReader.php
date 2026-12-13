<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentInsight;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Turns a document's extracted text into readable blocks (numbered clauses where
 * the text has them) and ties each AI finding to the clause it most likely came from.
 *
 * Linking is deterministic, in order of confidence:
 *   1. an explicit reference in the finding ("Section 9", "§12", source_hint)
 *   2. keyword overlap between the finding and a clause's heading and body
 * A finding with no confident match is shown unlinked rather than guessed.
 */
class DocumentReader
{
    private const STOPWORDS = [
        'the', 'and', 'for', 'with', 'that', 'this', 'from', 'shall', 'must', 'which', 'what', 'when', 'than',
        'their', 'there', 'will', 'should', 'could', 'would', 'about', 'after', 'before', 'under', 'only',
        'each', 'every', 'any', 'into', 'over', 'such', 'been', 'being', 'have', 'does', 'more', 'most',
        'less', 'least', 'party', 'parties', 'tenant', 'landlord', 'lease', 'agreement', 'clause', 'section',
        'term', 'terms', 'standard', 'typical', 'worth', 'tracking', 'date', 'days', 'consistent',
    ];

    /**
     * @return array{blocks: array<int, array{type: string, number: ?string, heading: ?string, body: string}>, numbered: bool}
     */
    public function blocks(?string $text): array
    {
        $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));
        if ($text === '') {
            return ['blocks' => [], 'numbered' => false];
        }

        $paragraphs = preg_split('/\n\s*\n/', $text) ?: [];
        $blocks = [];

        foreach ($paragraphs as $i => $raw) {
            // Re-flow hard-wrapped lines into one paragraph.
            $para = trim(preg_replace('/\s*\n\s*/', ' ', trim($raw)));
            if ($para === '') {
                continue;
            }

            if (preg_match('/^(?:Section|Article|Clause|§)\s*(\d+(?:\.\d+)*)\s*[-–—:.]?\s*([^.\n]{1,60})\.\s*(.*)$/iu', $para, $m)
                || preg_match('/^(\d+(?:\.\d+)*)\.\s+([A-Z][^.\n]{1,60})\.\s*(.*)$/u', $para, $m)) {
                $blocks[] = ['type' => 'clause', 'number' => $m[1], 'heading' => trim($m[2]), 'body' => trim($m[3])];
                continue;
            }

            $isTitle = $i === 0 && mb_strlen($para) <= 90 && mb_strtoupper($para) === $para;
            $blocks[] = ['type' => $isTitle ? 'title' : 'text', 'number' => null, 'heading' => null, 'body' => $para];
        }

        return [
            'blocks' => $blocks,
            'numbered' => collect($blocks)->where('type', 'clause')->count() >= 2,
        ];
    }

    /**
     * Find the clause number a finding most likely cites.
     *
     * @param  array<int, array{type: string, number: ?string, heading: ?string, body: string}>  $blocks
     */
    public function locate(array $blocks, string ...$texts): ?string
    {
        $clauses = array_values(array_filter($blocks, fn ($b) => $b['type'] === 'clause'));
        if (! $clauses) {
            return null;
        }
        $numbers = array_column($clauses, 'number');
        $haystack = implode(' ', array_filter($texts));

        if (preg_match('/(?:Section|Article|Clause|§)\s*(\d+(?:\.\d+)*)/iu', $haystack, $m) && in_array($m[1], $numbers, true)) {
            return $m[1];
        }

        $words = $this->keywords($haystack);
        if (! $words) {
            return null;
        }

        $best = null;
        $bestScore = 0;
        foreach ($clauses as $clause) {
            $heading = $this->keywords($clause['heading'] ?? '');
            $body = $this->keywords($clause['body']);
            $score = 0;
            foreach ($words as $word) {
                if (in_array($word, $heading, true)) {
                    $score += 3;
                } elseif (in_array($word, $body, true)) {
                    $score += 1;
                }
            }
            if ($score > $bestScore) {
                $best = $clause['number'];
                $bestScore = $score;
            }
        }

        return $bestScore >= 2 ? $best : null;
    }

    /**
     * Everything the reader view needs, with each finding carrying its clause and a stable key.
     */
    public function read(Document $document, ?DocumentInsight $insight): array
    {
        ['blocks' => $blocks, 'numbered' => $numbered] = $this->blocks($document->extracted_text);
        $link = fn (string ...$t) => $numbered ? $this->locate($blocks, ...$t) : null;
        $severityRank = ['high' => 0, 'medium' => 1, 'low' => 2];

        $risks = collect($insight?->risks_json ?? [])
            ->map(fn ($r) => [
                'title' => $r['title'] ?? 'Untitled risk',
                'severity' => strtolower($r['severity'] ?? 'low'),
                'reason' => $r['reason'] ?? '',
                'clause' => $link($r['section'] ?? '', $r['title'] ?? '', $r['reason'] ?? ''),
            ])
            ->sortBy(fn ($r) => $severityRank[$r['severity']] ?? 3)
            ->values()
            ->map(fn ($r, $i) => $r + ['key' => "risk-{$i}"]);

        $deadlines = collect($insight?->deadlines_json ?? [])
            ->map(function ($d) use ($link) {
                $date = $this->parseDate($d['date'] ?? null);

                return [
                    'title' => $d['title'] ?? 'Untitled deadline',
                    'reason' => $d['reason'] ?? '',
                    'date' => $date,
                    'clause' => $link($d['title'] ?? '', $d['reason'] ?? ''),
                ];
            })
            ->sortBy(fn ($d) => $d['date']?->timestamp ?? PHP_INT_MAX)
            ->values()
            ->map(fn ($d, $i) => $d + ['key' => "deadline-{$i}"]);

        $obligations = collect($insight?->obligations_json ?? [])
            ->map(fn ($o, $i) => [
                'key' => "obligation-{$i}",
                'party' => $o['party'] ?? null,
                'text' => $o['obligation'] ?? '',
                'clause' => $link($o['source_hint'] ?? '', $o['obligation'] ?? ''),
            ]);

        $questions = collect($insight?->questions_json ?? [])
            ->map(fn ($q, $i) => ['key' => "question-{$i}", 'text' => (string) $q, 'clause' => $link((string) $q)]);

        // Which findings cite each clause (for the page's margin marks).
        $citations = [];
        foreach (['risk' => $risks, 'deadline' => $deadlines, 'obligation' => $obligations, 'question' => $questions] as $kind => $items) {
            foreach ($items as $item) {
                if ($item['clause']) {
                    $citations[$item['clause']][$kind] = ($citations[$item['clause']][$kind] ?? 0) + 1;
                }
            }
        }

        return compact('blocks', 'numbered', 'risks', 'deadlines', 'obligations', 'questions', 'citations');
    }

    public function parseDate(?string $value): ?Carbon
    {
        if (! $value || in_array(strtolower($value), ['unknown', 'n/a', 'none', 'recurring'], true)) {
            return null;
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return array<int, string> */
    private function keywords(string $text): array
    {
        $words = preg_split('/[^a-z0-9]+/', Str::lower($text)) ?: [];
        $words = array_filter($words, fn ($w) => mb_strlen($w) > 3 && ! in_array($w, self::STOPWORDS, true));

        // Light stemming so "renewal"/"renew", "inspection"/"inspect", "terminate"/"termination" meet.
        return array_values(array_unique(array_map(
            fn ($w) => preg_replace('/(ation|ions|ion|als|al|ing|ed|es|s)$/', '', $w),
            $words,
        )));
    }
}
