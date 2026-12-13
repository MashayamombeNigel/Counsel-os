@php
    $legacy = ['overview' => 'brief', 'insights' => 'brief', 'timeline' => 'activity'];
    $requestedTab = request()->query('tab', 'brief');
    $tab = $legacy[$requestedTab] ?? $requestedTab;
    $tab = in_array($tab, ['brief', 'documents', 'tasks', 'research', 'activity'], true) ? $tab : 'brief';

    $today = now()->startOfDay();
    $openTasks = $tasks->where('status', '!=', 'done');
    $doneTasks = $tasks->where('status', 'done');
    $taskGroups = [
        'Overdue' => $openTasks->filter(fn ($t) => $t->due_date && $t->due_date->lt($today)),
        'Upcoming' => $openTasks->filter(fn ($t) => $t->due_date && $t->due_date->gte($today)),
        'No due date' => $openTasks->filter(fn ($t) => ! $t->due_date),
    ];
    $openTaskForm = request()->filled('prefill_title') || $errors->hasAny(['title', 'due_date', 'priority', 'description']);

    $tabs = [
        'brief' => ['Brief', null, 'bg-ink'],
        'documents' => ['Documents', $documents->count(), 'bg-ink'],
        'tasks' => ['Tasks', $openTasks->count(), 'bg-tab-task'],
        'research' => ['Research', $researchSessions->count(), 'bg-tab-research'],
        'activity' => ['Activity', null, 'bg-ink'],
    ];
    $opened = $matter->opened_at ? \Illuminate\Support\Carbon::createFromTimestamp($matter->opened_at) : $matter->created_at;
@endphp

<x-app-layout :title="$matter->title">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]"
         x-data="{ tab: '{{ $tab }}', go(t) { this.tab = t; const u = new URL(location); u.searchParams.set('tab', t); ['prefill_title','prefill_due_date','prefill_reason','source_document_id'].forEach(k => u.searchParams.delete(k)); history.replaceState(null, '', u); } }">

        <x-page-header :title="$matter->title" :back="route('matters.index')" back-label="Matters" class="!mb-6">
            <x-slot:meta>
                <x-matter-status-badge :status="$matter->status" />
                <span aria-hidden="true">·</span>
                <a href="{{ route('clients.show', $matter->client) }}" class="hover:text-ink underline decoration-rule underline-offset-[3px]">{{ $matter->client->name }}</a>
                @if ($matter->practice_area)
                    <span aria-hidden="true">·</span><span>{{ $matter->practice_area }}</span>
                @endif
                <span aria-hidden="true">·</span>
                <span>Opened {{ $opened->format('M j, Y') }}</span>
            </x-slot:meta>
            <x-slot:actions>
                <a href="{{ route('matters.edit', $matter) }}" class="btn btn-secondary"><x-glyph name="pen" class="w-4 h-4" /> Edit</a>
                <button type="button" class="btn btn-primary" @click="go('documents'); $nextTick(() => document.getElementById('upload-file')?.focus())">
                    <x-glyph name="upload" class="w-4 h-4" /> Upload document
                </button>
            </x-slot:actions>
        </x-page-header>

        {{-- Tabs --}}
        <div role="tablist" aria-label="Matter sections" class="flex gap-6 border-b border-rule mb-8 overflow-x-auto -mx-5 px-5 sm:mx-0 sm:px-0">
            @foreach ($tabs as $key => [$label, $count, $tone])
                <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                        :aria-selected="(tab === '{{ $key }}').toString()" @click="go('{{ $key }}')"
                        class="relative h-11 flex items-center gap-1.5 text-[15px] whitespace-nowrap transition-colors duration-150"
                        :class="tab === '{{ $key }}' ? 'text-ink font-semibold' : 'text-muted hover:text-ink'">
                    {{ $label }}
                    @if ($count)
                        <span class="text-[13px] tabular-nums text-muted font-medium">{{ $count }}</span>
                    @endif
                    <span class="absolute inset-x-0 bottom-[-1px] h-[3px] {{ $tone }}" x-show="tab === '{{ $key }}'" aria-hidden="true"></span>
                </button>
            @endforeach
        </div>

        {{-- BRIEF --}}
        <section role="tabpanel" id="panel-brief" aria-labelledby="tab-brief" x-show="tab === 'brief'" @if ($tab !== 'brief') x-cloak @endif
                 class="grid grid-cols-[minmax(0,1fr)] gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-10">
                <div>
                    <div class="section-head">
                        <h2 class="section-title">Needs attention</h2>
                        <span class="text-sm text-muted tabular-nums">{{ $attention->count() }}</span>
                    </div>
                    @if ($attention->isEmpty())
                        <p class="text-[15px] text-muted">Nothing is overdue, due in the next two weeks, or flagged high risk on this matter.</p>
                    @else
                        <ul>
                            @foreach ($attention as $item)
                                <x-attention-row :item="$item" :show-matter="false" />
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div>
                    <div class="section-head">
                        <h2 class="section-title">Documents</h2>
                        <button type="button" class="text-sm link" @click="go('documents')">Manage</button>
                    </div>
                    @if ($documents->isEmpty())
                        <x-empty-state title="No documents yet" icon="doc">
                            Upload a lease or contract and CounselOS flags its risks, obligations and deadlines.
                        </x-empty-state>
                    @else
                        <ul>
                            @foreach ($documents as $document)
                                @php $c = $findingCounts[$document->id] ?? null; @endphp
                                <li class="group relative flex items-center gap-4 py-3.5 border-b border-rule last:border-b-0">
                                    <x-glyph name="doc" class="w-5 h-5 text-muted" />
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('documents.show', $document) }}" class="block truncate text-[15px] font-semibold hover:text-ox after:absolute after:inset-0">{{ $document->original_name }}</a>
                                        <p class="mt-0.5 text-sm text-muted">
                                            @if ($c)
                                                <span class="tabular-nums">{{ $c['risks'] }} {{ Str::plural('risk', $c['risks']) }}@if ($c['high']) ({{ $c['high'] }} high)@endif · {{ $c['deadlines'] }} {{ Str::plural('deadline', $c['deadlines']) }} · {{ $c['obligations'] }} {{ Str::plural('obligation', $c['obligations']) }}</span>
                                            @else
                                                <x-document-processing-badge :status="$document->processing_status" />
                                            @endif
                                        </p>
                                    </div>
                                    <span class="relative hidden sm:inline text-sm font-semibold text-ox">Open reader</span>
                                    <x-glyph name="arrow-right" class="w-4 h-4 text-ox transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transition-none" />
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-10">
                <div>
                    <div class="section-head"><h2 class="section-title">About this matter</h2></div>
                    @if ($matter->description)
                        <p class="text-[15px] leading-relaxed">{{ $matter->description }}</p>
                    @endif
                    <dl class="mt-4 grid grid-cols-[7rem_1fr] gap-y-2 text-sm">
                        <dt class="text-muted">Client</dt>
                        <dd><a href="{{ route('clients.show', $matter->client) }}" class="link">{{ $matter->client->name }}</a></dd>
                        <dt class="text-muted">Practice area</dt><dd>{{ $matter->practice_area ?? '—' }}</dd>
                        <dt class="text-muted">Status</dt><dd><x-matter-status-badge :status="$matter->status" /></dd>
                        <dt class="text-muted">Opened</dt><dd class="tabular-nums">{{ $opened->format('M j, Y') }}</dd>
                        <dt class="text-muted">Open tasks</dt><dd class="tabular-nums">{{ $openTasks->count() }}</dd>
                    </dl>
                </div>

                <div>
                    <div class="section-head">
                        <h2 class="section-title">Latest activity</h2>
                        <button type="button" class="text-sm link" @click="go('activity')">All</button>
                    </div>
                    @include('matters.partials.activity-log', ['entries' => $activity->take(5)])
                </div>
            </aside>
        </section>

        {{-- DOCUMENTS --}}
        <section role="tabpanel" id="panel-documents" aria-labelledby="tab-documents" x-show="tab === 'documents'" @if ($tab !== 'documents') x-cloak @endif
                 class="grid grid-cols-[minmax(0,1fr)] gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="section-head">
                    <h2 class="section-title">Documents</h2>
                    <span class="text-sm text-muted tabular-nums">{{ $documents->count() }}</span>
                </div>
                @if ($documents->isEmpty())
                    <x-empty-state title="No documents yet" icon="doc">Upload the first one with the form on this page.</x-empty-state>
                @else
                    <ul>
                        @foreach ($documents as $document)
                            <li class="group relative grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_10rem_auto] items-center gap-x-4 gap-y-1 py-3.5 border-b border-rule last:border-b-0">
                                <div class="min-w-0">
                                    <a href="{{ route('documents.show', $document) }}" class="block truncate text-[15px] font-semibold hover:text-ox after:absolute after:inset-0">{{ $document->original_name }}</a>
                                    <p class="mt-0.5 text-sm text-muted tabular-nums">
                                        {{ str($document->document_type)->replace('_', ' ')->ucfirst() }} · {{ number_format($document->file_size / 1024, 1) }} KB · {{ $document->created_at->format('M j, Y') }}
                                    </p>
                                </div>
                                <x-document-processing-badge :status="$document->processing_status" class="hidden sm:inline-flex" />
                                <x-glyph name="arrow-right" class="w-4 h-4 text-muted group-hover:text-ink" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="lg:col-span-4">
                <div class="section-head"><h2 class="section-title">Upload a document</h2></div>
                <form method="POST" action="{{ route('matters.documents.store', $matter) }}" enctype="multipart/form-data" class="space-y-4"
                      x-data="{ busy: false, name: '' }" @submit="if (busy) $event.preventDefault(); busy = true">
                    @csrf
                    <label for="upload-file"
                           class="flex flex-col items-center justify-center gap-2 border border-dashed border-ink/25 bg-white px-4 py-8 text-center cursor-pointer hover:border-ox transition-colors duration-150 focus-within:border-ox">
                        <x-glyph name="upload" class="w-6 h-6 text-muted" />
                        <span class="text-[15px] font-semibold" x-text="name || 'Choose a PDF or Word file'">Choose a PDF or Word file</span>
                        <span class="text-[13px] text-muted">PDF or DOCX, up to 20 MB</span>
                        <input id="upload-file" type="file" name="file" accept=".pdf,.docx" required class="sr-only"
                               @change="name = $event.target.files[0]?.name || ''">
                    </label>
                    @error('file') <p class="field-error">{{ $message }}</p> @enderror

                    <div>
                        <label for="document_type" class="field-label">Document type</label>
                        <select id="document_type" name="document_type" required class="field h-11">
                            @foreach (['contract' => 'Contract', 'lease' => 'Lease', 'title_deed' => 'Title deed', 'correspondence' => 'Correspondence', 'research' => 'Research', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('document_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('document_type') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <button class="btn btn-primary w-full" :disabled="busy">
                        <span x-show="!busy">Upload</span><span x-show="busy" x-cloak>Uploading…</span>
                    </button>
                    <p class="field-hint">After upload, extract the text and run analysis from the document page.</p>
                </form>
            </div>
        </section>

        {{-- TASKS --}}
        <section role="tabpanel" id="panel-tasks" aria-labelledby="tab-tasks" x-show="tab === 'tasks'" @if ($tab !== 'tasks') x-cloak @endif
                 class="max-w-[860px]" x-data="{ adding: @js($openTaskForm) }">
            <div class="flex items-center justify-between gap-4 mb-6">
                <p class="text-[15px] text-muted">{{ $openTasks->count() }} open · {{ $doneTasks->count() }} done</p>
                <button type="button" class="btn btn-primary" @click="adding = true; $nextTick(() => $refs.taskTitle.focus())" x-show="!adding">
                    <x-glyph name="plus" class="w-4 h-4" /> New task
                </button>
            </div>

            <form method="POST" action="{{ route('matters.tasks.store', $matter) }}" x-show="adding" x-cloak
                  class="mb-10 border border-rule bg-white p-5 space-y-4" x-data="busyForm" @submit="submit($event)">
                @csrf
                <input type="hidden" name="source_document_id" value="{{ old('source_document_id', request()->query('source_document_id')) }}">
                <div>
                    <label for="task-title" class="field-label">Task</label>
                    <input id="task-title" x-ref="taskTitle" type="text" name="title" required maxlength="160" class="field h-11"
                           value="{{ old('title', request()->query('prefill_title')) }}" @error('title') aria-invalid="true" @enderror>
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="task-due" class="field-label">Due date</label>
                        <input id="task-due" type="date" name="due_date" class="field h-11" value="{{ old('due_date', request()->query('prefill_due_date')) }}">
                        @error('due_date') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="task-priority" class="field-label">Priority</label>
                        <select id="task-priority" name="priority" required class="field h-11">
                            @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="task-description" class="field-label">Notes <span class="font-normal text-muted">(optional)</span></label>
                    <textarea id="task-description" name="description" rows="2" maxlength="2000" class="field">{{ old('description', request()->query('prefill_reason')) }}</textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn btn-quiet" @click="adding = false">Cancel</button>
                    <button class="btn btn-primary" :disabled="busy">Add task</button>
                </div>
            </form>

            @if ($tasks->isEmpty())
                <x-empty-state title="No tasks yet" icon="check">
                    Add one here, or track a deadline straight from a document's margin.
                </x-empty-state>
            @endif

            @foreach ($taskGroups as $group => $groupTasks)
                @if ($groupTasks->isNotEmpty())
                    <div class="mb-10">
                        <div class="section-head">
                            <h2 class="section-title {{ $group === 'Overdue' ? 'text-redline' : '' }}">{{ $group }}</h2>
                            <span class="text-sm text-muted tabular-nums">{{ $groupTasks->count() }}</span>
                        </div>
                        <ul>
                            @foreach ($groupTasks as $task)
                                @include('matters.partials.task-row', ['task' => $task, 'today' => $today])
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach

            @if ($doneTasks->isNotEmpty())
                <details class="group/done">
                    <summary class="section-head cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                        <h2 class="section-title">Done</h2>
                        <span class="flex items-center gap-1 text-sm text-muted tabular-nums">{{ $doneTasks->count() }}
                            <x-glyph name="chevron-down" class="w-4 h-4 transition-transform duration-200 group-open/done:rotate-180 motion-reduce:transition-none" />
                        </span>
                    </summary>
                    <ul>
                        @foreach ($doneTasks as $task)
                            @include('matters.partials.task-row', ['task' => $task, 'today' => $today])
                        @endforeach
                    </ul>
                </details>
            @endif
        </section>

        {{-- RESEARCH --}}
        <section role="tabpanel" id="panel-research" aria-labelledby="tab-research" x-show="tab === 'research'" @if ($tab !== 'research') x-cloak @endif
                 class="max-w-[860px]">
            <form method="POST" action="{{ route('matters.research.store', $matter) }}" class="border border-rule bg-white p-5"
                  x-data="busyForm" @submit="submit($event)">
                @csrf
                <label for="research-query" class="field-label">Ask a question about this matter</label>
                <textarea id="research-query" name="query" rows="2" maxlength="1000" required class="field"
                          placeholder="What liabilities does the tenant assume?" @error('query') aria-invalid="true" @enderror>{{ old('query') }}</textarea>
                @error('query') <p class="field-error">{{ $message }}</p> @enderror
                <div class="mt-3 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[13px] text-muted max-w-[52ch]">Answered only from this matter's analyzed documents. Review assistance, not legal advice.</p>
                    <button class="btn btn-primary shrink-0" :disabled="busy">
                        <span x-show="!busy">Ask</span><span x-show="busy" x-cloak>Reading the documents…</span>
                    </button>
                </div>
            </form>

            @if ($researchSessions->isEmpty())
                <x-empty-state class="mt-8" title="No questions asked yet" icon="chat">
                    Answers cite the documents they come from, so you can check the source.
                </x-empty-state>
            @else
                <div class="mt-10 space-y-10">
                    @foreach ($researchSessions as $session)
                        <article>
                            <div class="section-head">
                                <h2 class="section-title text-balance">{{ $session->query }}</h2>
                                <time class="text-sm text-muted whitespace-nowrap tabular-nums" datetime="{{ $session->created_at->toIso8601String() }}">{{ $session->created_at->format('M j, Y') }}</time>
                            </div>
                            <div class="text-[15px] leading-relaxed whitespace-pre-line max-w-[72ch]">{{ $session->response }}</div>
                            @if (! empty($session->sources_json))
                                <p class="mt-4 text-[13px] text-muted">
                                    Sources:
                                    @foreach ($session->sources_json as $source)
                                        @php $doc = $documents->firstWhere('original_name', $source); @endphp
                                        @if ($doc)<a href="{{ route('documents.show', $doc) }}" class="link">{{ $source }}</a>@else{{ $source }}@endif{{ $loop->last ? '' : ', ' }}
                                    @endforeach
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ACTIVITY --}}
        <section role="tabpanel" id="panel-activity" aria-labelledby="tab-activity" x-show="tab === 'activity'" @if ($tab !== 'activity') x-cloak @endif
                 class="max-w-[860px]">
            @include('matters.partials.activity-log', ['entries' => $activity, 'withTime' => true])
        </section>
    </div>
</x-app-layout>
