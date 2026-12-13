@php
    $matter = $document->matter;
    $today = now()->startOfDay();
    [$risks, $deadlines, $obligations, $questions] = [$reader['risks'], $reader['deadlines'], $reader['obligations'], $reader['questions']];

    $tabs = collect([
        'risks' => ['Risks', $risks, 'bg-tab-risk'],
        'deadlines' => ['Deadlines', $deadlines, 'bg-tab-deadline'],
        'obligations' => ['Obligations', $obligations, 'bg-tab-task'],
        'questions' => ['Questions', $questions, 'bg-tab-research'],
    ])->filter(fn ($t) => $t[1]->isNotEmpty());

    $findings = [];
    foreach ($tabs as $tabKey => [$label, $items]) {
        foreach ($items as $item) {
            $findings[$item['key']] = ['tab' => $tabKey, 'clause' => $item['clause']];
        }
    }

    // Deep link from the dashboard / matter brief: ?finding=risk-0
    $requested = request()->query('finding');
    $initialActive = isset($findings[$requested]) ? $requested : array_key_first($findings);
    $initialTab = $initialActive ? $findings[$initialActive]['tab'] : $tabs->keys()->first();

    $clauseTitles = collect($reader['blocks'])->where('type', 'clause')->mapWithKeys(fn ($b) => [$b['number'] => $b['heading']]);
    $clauseRef = fn ($n) => $n ? '§' . $n . ($clauseTitles[$n] ? ' ' . $clauseTitles[$n] : '') : null;

    $severity = [
        'high' => ['High', 'bg-redline', 'text-redline'],
        'medium' => ['Medium', 'bg-tab-risk', 'text-ink'],
        'low' => ['Low', 'bg-muted/40', 'text-muted'],
    ];
    $marks = ['risk' => 'bg-tab-risk', 'deadline' => 'bg-tab-deadline', 'obligation' => 'bg-tab-task', 'question' => 'bg-tab-research'];
    $wordCount = str_word_count((string) $document->extracted_text);
@endphp

<x-app-layout :title="$document->original_name" canvas="desk">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">

        <x-page-header :title="$document->original_name"
                       :back="route('matters.show', ['matter' => $matter, 'tab' => 'documents'])"
                       :back-label="$matter->title">
            <x-slot:meta>
                <x-document-processing-badge :status="$document->processing_status" />
                <span aria-hidden="true">·</span>
                <span>{{ str($document->document_type)->replace('_', ' ')->ucfirst() }}</span>
                <span aria-hidden="true">·</span>
                <span class="tabular-nums">{{ number_format($document->file_size / 1024, 1) }} KB</span>
                <span aria-hidden="true">·</span>
                <span>Uploaded {{ $document->created_at->format('M j, Y') }}</span>
            </x-slot:meta>
            <x-slot:actions>
                @switch($document->processing_status)
                    @case('uploaded')
                        <form method="POST" action="{{ route('documents.extract', $document) }}" x-data="busyForm" @submit="submit($event)">
                            @csrf
                            <button class="btn btn-primary" :disabled="busy"><x-glyph name="doc" class="w-4 h-4" /> Extract text</button>
                        </form>
                        @break
                    @case('extracting')
                        <a href="{{ request()->fullUrl() }}" class="btn btn-secondary"><x-glyph name="refresh" class="w-4 h-4" /> Check progress</a>
                        @break
                    @case('analysis_pending')
                        <form method="POST" action="{{ route('documents.analyze', $document) }}" x-data="busyForm" @submit="submit($event)">
                            @csrf
                            <button class="btn btn-primary" :disabled="busy">Run analysis</button>
                        </form>
                        @break
                    @case('failed')
                        <form method="POST" action="{{ route($document->extracted_text ? 'documents.analyze' : 'documents.extract', $document) }}" x-data="busyForm" @submit="submit($event)">
                            @csrf
                            <button class="btn btn-primary" :disabled="busy"><x-glyph name="refresh" class="w-4 h-4" /> Retry {{ $document->extracted_text ? 'analysis' : 'extraction' }}</button>
                        </form>
                        @break
                    @default
                        <a href="{{ route('matters.show', ['matter' => $matter, 'tab' => 'research']) }}" class="btn btn-secondary">
                            <x-glyph name="chat" class="w-4 h-4" /> Ask about this matter
                        </a>
                @endswitch
            </x-slot:actions>
        </x-page-header>

        @if ($document->processing_status === 'failed' && $document->error_message)
            <div role="alert" class="mb-6 flex items-start gap-3 border border-[#a4161a]/40 bg-[#fdf2f2] px-4 py-3 text-sm text-[#7a1013]">
                <x-glyph name="alert" class="w-4 h-4 mt-0.5" />
                <div><p class="font-semibold">Processing stopped</p><p class="mt-0.5">{{ $document->error_message }}</p></div>
            </div>
        @endif

        @if ($insight)
            <section class="mb-8 grid gap-6 lg:grid-cols-12" aria-label="Summary">
                <div class="lg:col-span-8">
                    <h2 class="text-[13px] font-semibold text-muted mb-1.5">Summary</h2>
                    <p class="text-base leading-relaxed max-w-[75ch]">{{ $insight->summary }}</p>
                </div>
                @if (! empty($insight->key_parties_json))
                    <div class="lg:col-span-4">
                        <h2 class="text-[13px] font-semibold text-muted mb-1.5">Parties</h2>
                        <ul class="space-y-1 text-[15px]">
                            @foreach ($insight->key_parties_json as $party)
                                <li>{{ $party }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        @endif

        <div class="grid grid-cols-[minmax(0,1fr)] gap-6 xl:grid-cols-[minmax(0,1fr)_30rem] items-start"
             x-data="docReader(@js(['tab' => $initialTab, 'active' => $initialActive, 'findings' => (object) $findings, 'tabs' => $tabs->keys()->values()]))">

            {{-- Margin: the findings, each pointing at its clause --}}
            <aside class="xl:order-2 xl:sticky xl:top-6 bg-paper border border-rule flex flex-col xl:max-h-[calc(100vh-3rem)]"
                   aria-label="Findings">
                @if ($tabs->isNotEmpty())
                    <div role="tablist" aria-label="Findings" class="flex border-b border-rule shrink-0 overflow-x-auto [scrollbar-width:none]" @keydown="onTabKey($event)">
                        @foreach ($tabs as $tabKey => [$label, $items, $tone])
                            <button type="button" role="tab" id="reader-tab-{{ $tabKey }}" aria-controls="reader-panel-{{ $tabKey }}"
                                    :aria-selected="(tab === '{{ $tabKey }}').toString()" :tabindex="tab === '{{ $tabKey }}' ? 0 : -1"
                                    @click="show('{{ $tabKey }}')"
                                    class="relative flex-none sm:flex-1 whitespace-nowrap h-12 px-3 sm:px-2 flex items-center justify-center gap-1.5 text-[13px] font-semibold transition-colors duration-150"
                                    :class="tab === '{{ $tabKey }}' ? 'text-ink' : 'text-muted hover:text-ink'">
                                <span class="w-2 h-2 {{ $tone }}" aria-hidden="true"></span>
                                {{ $label }}
                                <span class="tabular-nums font-medium text-muted">{{ $items->count() }}</span>
                                <span class="absolute inset-x-0 bottom-[-1px] h-[3px] {{ $tone }}" x-show="tab === '{{ $tabKey }}'" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex-1 min-h-0 overflow-y-auto">
                        {{-- Risks --}}
                        @if ($risks->isNotEmpty())
                            <div role="tabpanel" id="reader-panel-risks" aria-labelledby="reader-tab-risks" x-show="tab === 'risks'">
                                <ul>
                                    @foreach ($risks as $risk)
                                        @php [$sevLabel, $sevTone, $sevText] = $severity[$risk['severity']] ?? $severity['low']; @endphp
                                        <li id="finding-{{ $risk['key'] }}" class="border-b border-rule last:border-b-0">
                                            <button type="button" @click="pick('{{ $risk['key'] }}')" :aria-pressed="(active === '{{ $risk['key'] }}').toString()"
                                                    class="w-full text-left px-5 py-4 transition-colors duration-150"
                                                    :class="active === '{{ $risk['key'] }}' ? 'bg-white' : 'hover:bg-white/60'">
                                                <span class="flex items-start justify-between gap-4">
                                                    <span class="text-[15px] font-semibold leading-snug">{{ $risk['title'] }}</span>
                                                    <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold whitespace-nowrap {{ $sevText }}">
                                                        <span class="w-2 h-2 {{ $sevTone }}" aria-hidden="true"></span>{{ $sevLabel }}
                                                    </span>
                                                </span>
                                                <span class="block mt-1.5 text-sm text-muted leading-relaxed">{{ $risk['reason'] }}</span>
                                                @if ($risk['clause'])
                                                    <span class="block mt-2 text-[13px] font-medium tabular-nums transition-colors duration-150"
                                                          :class="active === '{{ $risk['key'] }}' ? 'text-redline' : 'text-muted'">{{ $clauseRef($risk['clause']) }}</span>
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Deadlines --}}
                        @if ($deadlines->isNotEmpty())
                            <div role="tabpanel" id="reader-panel-deadlines" aria-labelledby="reader-tab-deadlines" x-show="tab === 'deadlines'" x-cloak>
                                <ul>
                                    @foreach ($deadlines as $deadline)
                                        @php
                                            $task = $tasksFromDocument[mb_strtolower($deadline['title'])] ?? null;
                                            $date = $deadline['date'];
                                            $days = $date ? (int) $today->diffInDays($date, false) : null;
                                        @endphp
                                        <li id="finding-{{ $deadline['key'] }}" class="border-b border-rule last:border-b-0"
                                            :class="active === '{{ $deadline['key'] }}' ? 'bg-white' : ''">
                                            <button type="button" @click="pick('{{ $deadline['key'] }}')" :aria-pressed="(active === '{{ $deadline['key'] }}').toString()"
                                                    class="w-full text-left px-5 pt-4 pb-3 transition-colors duration-150"
                                                    :class="active === '{{ $deadline['key'] }}' ? '' : 'hover:bg-white/60'">
                                                @if ($date)
                                                    <span class="flex items-baseline justify-between gap-4">
                                                        <span class="text-xl font-semibold tracking-[-0.015em] tabular-nums text-tab-deadline">{{ $date->format('M j, Y') }}</span>
                                                        <span class="text-[13px] font-medium whitespace-nowrap {{ $days < 0 && (! $task || $task->status !== 'done') ? 'text-redline' : 'text-muted' }}">
                                                            @if ($days === 0) Today
                                                            @elseif ($days > 0) In {{ $days }} {{ Str::plural('day', $days) }}
                                                            @else {{ abs($days) }} {{ Str::plural('day', abs($days)) }} ago
                                                            @endif
                                                        </span>
                                                    </span>
                                                @else
                                                    <span class="text-[13px] font-semibold text-muted">No fixed date</span>
                                                @endif
                                                <span class="block mt-1 text-[15px] font-semibold leading-snug">{{ $deadline['title'] }}</span>
                                                <span class="block mt-1 text-sm text-muted leading-relaxed">{{ $deadline['reason'] }}</span>
                                                @if ($deadline['clause'])
                                                    <span class="block mt-2 text-[13px] font-medium tabular-nums transition-colors duration-150"
                                                          :class="active === '{{ $deadline['key'] }}' ? 'text-redline' : 'text-muted'">{{ $clauseRef($deadline['clause']) }}</span>
                                                @endif
                                            </button>
                                            <div class="px-5 pb-4">
                                                @if ($task)
                                                    <a href="{{ route('matters.show', ['matter' => $matter, 'tab' => 'tasks']) }}"
                                                       class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-tab-task hover:underline">
                                                        <x-glyph name="check" class="w-4 h-4" />
                                                        {{ $task->status === 'done' ? 'Task done' : 'Tracked as a task' }}
                                                    </a>
                                                @else
                                                    <form method="POST" action="{{ route('matters.tasks.store', $matter) }}" x-data="busyForm" @submit="submit($event)">
                                                        @csrf
                                                        <input type="hidden" name="return" value="document">
                                                        <input type="hidden" name="source_document_id" value="{{ $document->id }}">
                                                        <input type="hidden" name="title" value="{{ Str::limit($deadline['title'], 155, '') }}">
                                                        <input type="hidden" name="description" value="{{ Str::limit($deadline['reason'], 1990, '') }}">
                                                        <input type="hidden" name="due_date" value="{{ $date?->format('Y-m-d') }}">
                                                        <input type="hidden" name="priority" value="{{ $date && $days <= 30 ? 'high' : 'medium' }}">
                                                        <button class="btn btn-secondary btn-sm" :disabled="busy">
                                                            <x-glyph name="plus" class="w-4 h-4" /> Track as task
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Obligations --}}
                        @if ($obligations->isNotEmpty())
                            <div role="tabpanel" id="reader-panel-obligations" aria-labelledby="reader-tab-obligations" x-show="tab === 'obligations'" x-cloak>
                                <ul>
                                    @foreach ($obligations as $obligation)
                                        <li id="finding-{{ $obligation['key'] }}" class="border-b border-rule last:border-b-0">
                                            <button type="button" @click="pick('{{ $obligation['key'] }}')" :aria-pressed="(active === '{{ $obligation['key'] }}').toString()"
                                                    class="w-full text-left px-5 py-4 transition-colors duration-150"
                                                    :class="active === '{{ $obligation['key'] }}' ? 'bg-white' : 'hover:bg-white/60'">
                                                @if ($obligation['party'])
                                                    <span class="block text-[13px] font-semibold text-muted">{{ $obligation['party'] }}</span>
                                                @endif
                                                <span class="block mt-0.5 text-[15px] leading-snug">{{ $obligation['text'] }}</span>
                                                @if ($obligation['clause'])
                                                    <span class="block mt-2 text-[13px] font-medium tabular-nums transition-colors duration-150"
                                                          :class="active === '{{ $obligation['key'] }}' ? 'text-redline' : 'text-muted'">{{ $clauseRef($obligation['clause']) }}</span>
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Questions for the reviewing lawyer --}}
                        @if ($questions->isNotEmpty())
                            <div role="tabpanel" id="reader-panel-questions" aria-labelledby="reader-tab-questions" x-show="tab === 'questions'" x-cloak>
                                <p class="px-5 pt-4 text-[13px] text-muted">Open questions the analysis suggests raising before sign-off.</p>
                                <ul>
                                    @foreach ($questions as $question)
                                        <li id="finding-{{ $question['key'] }}" class="border-b border-rule last:border-b-0">
                                            <button type="button" @click="pick('{{ $question['key'] }}')" :aria-pressed="(active === '{{ $question['key'] }}').toString()"
                                                    class="w-full text-left px-5 py-4 transition-colors duration-150"
                                                    :class="active === '{{ $question['key'] }}' ? 'bg-white' : 'hover:bg-white/60'">
                                                <span class="block text-[15px] leading-snug">{{ $question['text'] }}</span>
                                                @if ($question['clause'])
                                                    <span class="block mt-2 text-[13px] font-medium tabular-nums transition-colors duration-150"
                                                          :class="active === '{{ $question['key'] }}' ? 'text-redline' : 'text-muted'">{{ $clauseRef($question['clause']) }}</span>
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="px-5 py-8">
                        @switch($document->processing_status)
                            @case('uploaded')
                                <p class="text-[15px] font-semibold">Not read yet</p>
                                <p class="mt-1.5 text-sm text-muted">Extract the text first. Analysis then flags risks, obligations and deadlines here, each tied to its clause.</p>
                                @break
                            @case('extracting')
                                <p class="text-[15px] font-semibold">Extracting text…</p>
                                <p class="mt-1.5 text-sm text-muted">This usually takes under a minute. Check progress to refresh.</p>
                                @break
                            @case('analysis_pending')
                                <p class="text-[15px] font-semibold">Ready for analysis</p>
                                <p class="mt-1.5 text-sm text-muted">The text is extracted. Run analysis to flag risks, obligations and deadlines.</p>
                                @break
                            @case('failed')
                                <p class="text-[15px] font-semibold">No findings yet</p>
                                <p class="mt-1.5 text-sm text-muted">Processing stopped before analysis finished. Retry from the top of the page.</p>
                                @break
                            @default
                                <p class="text-[15px] font-semibold">No findings</p>
                                <p class="mt-1.5 text-sm text-muted">The analysis didn't flag anything in this document.</p>
                        @endswitch
                    </div>
                @endif

                <p class="shrink-0 border-t border-rule px-5 py-3 text-[13px] text-muted">
                    AI findings are review assistance for a qualified legal professional, not legal advice.
                </p>
            </aside>

            {{-- The page itself --}}
            <article class="xl:order-1 min-w-0 bg-white shadow-[0_1px_2px_rgba(22,20,15,0.06),0_14px_36px_-14px_rgba(22,20,15,0.22)]"
                     aria-label="Document text">
                <div class="flex items-center justify-between gap-4 border-b border-rule px-6 sm:px-10 h-12 text-[13px] text-muted">
                    <span class="font-semibold text-ink">Document text</span>
                    @if ($document->extracted_text)
                        <span class="tabular-nums">
                            @if ($reader['numbered'])
                                {{ collect($reader['blocks'])->where('type', 'clause')->count() }} sections ·
                            @endif
                            {{ number_format($wordCount) }} words
                        </span>
                    @endif
                </div>

                @if ($reader['blocks'])
                    <div class="px-6 sm:px-10 py-8 font-lease text-[15.5px] leading-[1.65] space-y-3">
                        @foreach ($reader['blocks'] as $block)
                            @if ($block['type'] === 'title')
                                <h2 class="font-franklin text-[13px] font-semibold tracking-[0.06em] text-muted pb-1">{{ $block['body'] }}</h2>
                            @elseif ($block['type'] === 'text')
                                <p class="text-ink/80">{{ $block['body'] }}</p>
                            @else
                                @php $cites = $reader['citations'][$block['number']] ?? []; @endphp
                                <section id="clause-{{ $block['number'] }}"
                                         class="doc-clause relative -mx-3 px-3 py-1.5 scroll-mt-24 {{ $cites ? 'cursor-pointer' : '' }}"
                                         :class="clause === '{{ $block['number'] }}' && 'is-active'"
                                         @if ($cites) @click="fromClause('{{ $block['number'] }}')" @endif>
                                    <p>
                                        <span class="clause-num font-franklin text-[12px] font-semibold text-muted tabular-nums mr-1.5">§{{ $block['number'] }}</span>
                                        <strong class="font-semibold">{{ $block['heading'] }}.</strong>
                                        {{ $block['body'] }}
                                    </p>
                                    @if ($cites)
                                        <span class="absolute top-2.5 -right-4 sm:-right-7 flex flex-col gap-1">
                                            @foreach ($cites as $kind => $count)
                                                <span class="w-1.5 h-3 {{ $marks[$kind] }}" aria-hidden="true"></span>
                                            @endforeach
                                            <span class="sr-only">
                                                Cited by {{ collect($cites)->map(fn ($c, $k) => $c . ' ' . Str::plural($k, $c))->join(', ') }}
                                            </span>
                                        </span>
                                    @endif
                                </section>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="px-6 sm:px-10 py-12 text-center">
                        <x-glyph name="doc" class="w-6 h-6 mx-auto mb-3 text-muted" />
                        <p class="text-[15px] font-semibold">No text yet</p>
                        <p class="mt-1.5 text-sm text-muted">The document's text appears here once it's extracted.</p>
                    </div>
                @endif
            </article>
        </div>
    </div>
</x-app-layout>
