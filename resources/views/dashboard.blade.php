@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $firstName = Str::of(auth()->user()->name)->explode(' ')->first();
    $count = $attention->count();
@endphp

<x-app-layout title="Dashboard">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <header class="mb-10">
            <p class="text-sm text-muted">{{ $greeting }}, {{ $firstName }} · {{ now()->format('l, F j, Y') }}</p>
            <h1 class="mt-1.5 text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em]">
                @if ($count === 0)
                    Nothing needs your attention right now.
                @else
                    {{ $count }} {{ Str::plural('thing', $count) }} {{ $count === 1 ? 'needs' : 'need' }} your attention.
                @endif
            </h1>
        </header>

        <div class="grid grid-cols-[minmax(0,1fr)] gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-12">
                <section aria-labelledby="attention-title">
                    <div class="section-head">
                        <h2 id="attention-title" class="section-title">Needs attention</h2>
                        <span class="hidden sm:inline text-[13px] text-muted">Overdue first, then high risks and what's due in two weeks</span>
                    </div>
                    @if ($attention->isEmpty())
                        <x-empty-state title="You're clear" icon="check">
                            No overdue tasks, untracked deadlines, high risks or documents waiting on a step.
                        </x-empty-state>
                    @else
                        <ul>
                            @foreach ($attention as $item)
                                <x-attention-row :item="$item" />
                            @endforeach
                        </ul>
                    @endif
                </section>

                @if ($later->isNotEmpty())
                    <section aria-labelledby="later-title">
                        <div class="section-head">
                            <h2 id="later-title" class="section-title">Later</h2>
                            <span class="text-sm text-muted tabular-nums">{{ $later->count() }}</span>
                        </div>
                        <ul>
                            @foreach ($later as $task)
                                <li class="group relative flex items-baseline gap-4 py-3 border-b border-rule last:border-b-0">
                                    <span class="w-20 shrink-0 text-sm text-muted tabular-nums">{{ $task->due_date?->format('M j') ?? 'No date' }}</span>
                                    <a href="{{ route('matters.show', ['matter' => $task->matter_id, 'tab' => 'tasks']) }}"
                                       class="min-w-0 flex-1 truncate text-[15px] hover:text-ox after:absolute after:inset-0">{{ $task->title }}</a>
                                    <span class="hidden sm:block truncate max-w-[40%] text-sm text-muted">{{ $task->matter->title }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-12">
                <section aria-labelledby="matters-title">
                    <div class="section-head">
                        <h2 id="matters-title" class="section-title">Active matters</h2>
                        <a href="{{ route('matters.index') }}" class="text-sm link">All matters</a>
                    </div>
                    @if ($matters->isEmpty())
                        <x-empty-state title="No active matters" icon="folder">
                            <a href="{{ route('matters.create') }}" class="link">Open your first matter</a> to start reviewing documents.
                        </x-empty-state>
                    @else
                        <ul>
                            @foreach ($matters as $matter)
                                <li class="group relative py-3 border-b border-rule last:border-b-0">
                                    <a href="{{ route('matters.show', $matter) }}" class="block text-[15px] font-semibold leading-snug hover:text-ox after:absolute after:inset-0">{{ $matter->title }}</a>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-muted">
                                        <x-matter-status-badge :status="$matter->status" />
                                        <span aria-hidden="true">·</span>
                                        <span>{{ $matter->client?->name }}</span>
                                        <span aria-hidden="true">·</span>
                                        <span class="tabular-nums">{{ $matter->open_tasks_count }} open {{ Str::plural('task', $matter->open_tasks_count) }}</span>
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section aria-labelledby="activity-title">
                    <div class="section-head"><h2 id="activity-title" class="section-title">Recent activity</h2></div>
                    @if ($recentActivity->isEmpty())
                        <p class="text-[15px] text-muted">No activity yet.</p>
                    @else
                        <ol>
                            @foreach ($recentActivity as $entry)
                                <li class="grid grid-cols-[3.75rem_minmax(0,1fr)] gap-x-3 py-2 text-sm border-b border-rule/70 last:border-b-0">
                                    <time class="text-muted tabular-nums" datetime="{{ $entry->created_at->toIso8601String() }}">{{ $entry->created_at->format('M j') }}</time>
                                    <span class="leading-snug [overflow-wrap:anywhere]">
                                        {{ $entry->description }}
                                        @if ($entry->matter)
                                            <a href="{{ route('matters.show', $entry->matter) }}" class="block mt-0.5 text-[13px] text-muted hover:text-ink truncate">{{ $entry->matter->title }}</a>
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
