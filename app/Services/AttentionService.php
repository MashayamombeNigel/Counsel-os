<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Matter;
use App\Models\Task;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * One prioritised list of what needs a lawyer's attention, across all
 * active matters or within one. Built from data the app already has:
 * open tasks, flagged high risks, dated deadlines not yet tracked, and
 * documents waiting on a processing step.
 */
class AttentionService
{
    /** Tasks due within this many days count as needing attention. */
    private const TASK_WINDOW = 14;

    /** Untracked deadlines within this many days are surfaced. */
    private const DEADLINE_WINDOW = 60;

    public function __construct(
        protected DocumentReader $reader,
    ) {}

    /**
     * @return Collection<int, array{kind: string, title: string, matter: Matter, meta: string, urgent: bool, url: string, task: ?Task, rank: int, sort: int}>
     */
    public function items(?Matter $matter = null): Collection
    {
        $today = now()->startOfDay();
        $items = collect();

        $tasks = Task::query()
            ->with('matter.client')
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', $today->copy()->addDays(self::TASK_WINDOW))
            ->whereHas('matter', fn ($q) => $q->where('status', '!=', 'closed'))
            ->when($matter, fn ($q) => $q->where('matter_id', $matter->id))
            ->get();

        foreach ($tasks as $task) {
            $days = (int) $today->diffInDays($task->due_date, false);
            $items->push([
                'kind' => 'task',
                'title' => $task->title,
                'matter' => $task->matter,
                'meta' => match (true) {
                    $days < 0 => 'Overdue by ' . abs($days) . ' ' . Str::plural('day', abs($days)),
                    $days === 0 => 'Due today',
                    default => 'Due in ' . $days . ' ' . Str::plural('day', $days),
                } . ' · ' . $task->due_date->format('M j'),
                'urgent' => $days <= 0,
                'url' => route('matters.show', ['matter' => $task->matter_id, 'tab' => 'tasks']),
                'task' => $task,
                'rank' => $days < 0 ? 0 : 3,
                'sort' => $task->due_date->timestamp,
            ]);
        }

        $documents = Document::query()
            ->with(['matter.client', 'documentInsight'])
            ->whereHas('matter', fn ($q) => $q->where('status', '!=', 'closed'))
            ->when($matter, fn ($q) => $q->where('matter_id', $matter->id))
            ->get();

        foreach ($documents as $document) {
            if (in_array($document->processing_status, ['failed', 'uploaded', 'analysis_pending'], true)) {
                $items->push([
                    'kind' => 'document',
                    'title' => $document->original_name,
                    'matter' => $document->matter,
                    'meta' => match ($document->processing_status) {
                        'failed' => 'Processing failed · retry from the document',
                        'uploaded' => 'Uploaded · text not extracted yet',
                        default => 'Text extracted · ready for analysis',
                    },
                    'urgent' => $document->processing_status === 'failed',
                    'url' => route('documents.show', $document),
                    'task' => null,
                    'rank' => $document->processing_status === 'failed' ? 1 : 4,
                    'sort' => $document->created_at->timestamp,
                ]);
                continue;
            }

            if (! $document->documentInsight) {
                continue;
            }

            $read = $this->reader->read($document, $document->documentInsight);

            foreach ($read['risks']->where('severity', 'high') as $risk) {
                $items->push([
                    'kind' => 'risk',
                    'title' => $risk['title'],
                    'matter' => $document->matter,
                    'meta' => 'High risk' . ($risk['clause'] ? ' · §' . $risk['clause'] : '') . ' · ' . $document->original_name,
                    'urgent' => false,
                    'url' => route('documents.show', ['document' => $document, 'finding' => $risk['key']]),
                    'task' => null,
                    'rank' => 2,
                    'sort' => $document->created_at->timestamp,
                ]);
            }

            $tracked = Task::where('source_document_id', $document->id)->pluck('title')->map(fn ($t) => mb_strtolower($t));

            foreach ($read['deadlines'] as $deadline) {
                $date = $deadline['date'];
                if (! $date || $tracked->contains(mb_strtolower($deadline['title']))) {
                    continue;
                }
                $days = (int) $today->diffInDays($date, false);
                if ($days > self::DEADLINE_WINDOW) {
                    continue;
                }
                $items->push([
                    'kind' => 'deadline',
                    'title' => $deadline['title'],
                    'matter' => $document->matter,
                    'meta' => ($days < 0 ? 'Passed ' . abs($days) . ' ' . Str::plural('day', abs($days)) . ' ago' : 'In ' . $days . ' ' . Str::plural('day', $days))
                        . ' · ' . $date->format('M j') . ' · not tracked yet',
                    'urgent' => $days < 0,
                    'url' => route('documents.show', ['document' => $document, 'finding' => $deadline['key']]),
                    'task' => null,
                    'rank' => $days < 0 ? 0 : 2,
                    'sort' => $date->timestamp,
                ]);
            }
        }

        return $items->sortBy([['rank', 'asc'], ['sort', 'asc']])->values();
    }
}
