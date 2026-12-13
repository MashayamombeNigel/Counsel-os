@php
    // Mirrors the flagship matter in database/seeders/DemoDataSeeder.php so the
    // landing page shows exactly what a visitor finds after signing in.
    $opened = now()->subDays(6);
    $log = [
        [$opened, 'Matter opened for Acme Property Holdings'],
        [$opened->copy()->addDay(), 'Lease uploaded · 82 KB PDF'],
        [$opened->copy()->addDay(), 'Text extracted, ready for analysis'],
        [$opened->copy()->addDays(2), 'Analyzed · 3 risks, 3 obligations, 3 deadlines'],
        [$opened->copy()->addDays(3), 'Task created from the §15 deadline'],
    ];

    $clauses = [
        '4' => ['Rent', 'Tenant shall pay monthly rent of $4,200, due on the 1st of each month. A late payment penalty of 5% applies after a 5-day grace period.'],
        '7' => ['Maintenance', 'Tenant is responsible for interior maintenance and minor repairs. Landlord is responsible for structural and exterior maintenance.'],
        '9' => ['Insurance', 'Tenant shall maintain commercial general liability insurance of no less than $1,000,000 for the lease term.'],
        '12' => ['Termination', 'Either party may terminate with 60 days written notice. The notice delivery method is not explicitly defined, creating ambiguity as to what constitutes valid notice.'],
        '15' => ['Renewal', 'Tenant must provide written renewal notice no later than 90 days before the lease expiration date of March 1, 2027.'],
        '18' => ['Inspection', 'Landlord reserves the right to inspect the premises with 48 hours notice, no more than twice annually.'],
    ];

    $risks = [
        ['key' => 'termination', 'title' => 'Termination notice ambiguity', 'severity' => 'High', 'ref' => '§12', 'reason' => 'The lease does not define a valid notice delivery method, which could create a dispute over whether termination notice was properly given.'],
        ['key' => 'penalty', 'title' => 'Late payment penalty', 'severity' => 'Medium', 'ref' => '§4', 'reason' => 'A 5% penalty applies after only a 5-day grace period, which is tighter than typical commercial terms.'],
        ['key' => 'maintenance', 'title' => 'Maintenance obligations', 'severity' => 'Low', 'ref' => '§7', 'reason' => "The interior/exterior split is standard but should be confirmed against the unit's actual condition before signing."],
    ];

    $tabs = [
        'risks' => ['Risks', 'bg-tab-risk text-ink'],
        'deadlines' => ['Deadlines', 'bg-tab-deadline text-white'],
        'tasks' => ['Tasks', 'bg-tab-task text-white'],
        'research' => ['Research', 'bg-tab-research text-ink'],
    ];
    $arrow = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>';
@endphp

<section class="lg:grid lg:grid-cols-12 lg:min-h-[calc(100svh-4rem)]" aria-labelledby="hero-heading">

    {{-- Cover --}}
    <div class="lg:col-span-5 bg-ox text-white px-5 sm:px-8 lg:px-12 pt-12 pb-12 lg:py-12 flex flex-col justify-between gap-12">
        <div>
            <h1 id="hero-heading" class="text-[2.6rem] leading-[1.02] sm:text-6xl xl:text-[3.75rem] font-semibold tracking-[-0.035em] text-balance max-w-[12ch]">
                Every clause read. Every deadline tabbed.
            </h1>
            <p class="mt-7 text-lg leading-relaxed text-white/80 max-w-[40ch]">
                Upload a lease or contract to a matter. CounselOS flags the risks, pulls out obligations and deadlines, and turns them into tasks, each one tied to the clause it came from.
            </p>
            <div class="mt-9 flex flex-col sm:flex-row gap-3 sm:items-center">
                <a href="{{ route('login') }}" class="press inline-flex items-center justify-center gap-2 h-12 px-6 bg-white text-ox-deep font-semibold hover:bg-paper">
                    Open the demo binder {!! $arrow !!}
                </a>
                <a href="#how-it-works" class="press inline-flex items-center justify-center h-12 px-4 font-medium text-white/85 underline decoration-white/30 underline-offset-[6px] hover:decoration-white">
                    See how it works
                </a>
            </div>
        </div>

        <div class="text-sm max-w-[30rem]">
            {{-- The matter's processing log prints itself --}}
            <div class="border-t border-white/20 pt-5">
                <p class="font-semibold">Lease Review – Riverside Office Unit</p>
                <p class="text-white/75 mt-0.5 mb-4">Acme Property Holdings · Commercial Real Estate · In review</p>
                <ol class="space-y-2">
                    @foreach ($log as $i => [$date, $text])
                        <li class="log-line grid grid-cols-[3.5rem_1fr] gap-3" style="--d: {{ 150 + $i * 140 }}ms">
                            <time datetime="{{ $date->toDateString() }}" class="text-white/75 tabular-nums">{{ $date->format('M j') }}</time>
                            <span class="text-white/90">{{ $text }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>

    {{-- The open binder page --}}
    <div id="binder" class="lg:col-span-7 bg-desk px-3 sm:px-8 lg:pl-10 lg:pr-20 xl:pl-14 xl:pr-24 py-8 lg:py-6 flex items-center">
        <div x-data="binder" class="relative w-full max-w-[880px] mx-auto page-in">

            {{-- Exhibit tabs: top edge on small screens, fore-edge on desktop --}}
            <div role="tablist" aria-label="What CounselOS found" :aria-orientation="wide ? 'vertical' : 'horizontal'"
                 class="flex gap-1 px-2 lg:px-0 lg:flex-col lg:absolute lg:top-20 lg:left-full lg:gap-1.5 z-10">
                @foreach ($tabs as $key => [$label, $colors])
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" x-ref="tab-{{ $key }}"
                            :aria-selected="(tab === '{{ $key }}').toString()" :tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @click="show('{{ $key }}')" @keydown="onTabKey($event)"
                            class="{{ $colors }} press flex-1 lg:flex-none h-10 lg:h-auto lg:w-11 lg:py-5 px-2 text-sm font-semibold lg:[writing-mode:vertical-rl] transition-[transform,filter] duration-200 focus-visible:outline-ink"
                            :class="tab === '{{ $key }}' ? '' : 'translate-y-1 lg:translate-y-0 lg:-translate-x-1.5 brightness-[0.92] saturate-[0.85]'">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Page --}}
            <article x-ref="page" class="relative bg-white border border-rule shadow-[0_18px_40px_-12px_rgba(22,20,15,0.25)]">
                <header class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 px-5 sm:px-8 py-4 border-b border-rule">
                    <p class="font-semibold text-[15px] truncate">Sample_Commercial_Lease_Agreement.pdf</p>
                    <p class="text-xs text-muted">Synthetic sample lease · demo matter · Doc 1</p>
                </header>

                <div class="flex flex-col lg:grid lg:grid-cols-[minmax(0,1fr)_300px]">
                    {{-- Lease text --}}
                    <div class="order-2 lg:order-none px-5 sm:px-8 pt-5 pb-6 font-lease text-[14.5px] leading-[1.5] text-ink/90">
                        <p class="lg:hidden -mt-5 mb-3 flex items-stretch gap-2.5 font-franklin text-xs font-semibold text-redline" aria-live="polite">
                            <span class="w-px bg-redline" aria-hidden="true"></span>
                            <span class="pt-4" x-text="'Source clause §' + activeClause + ', from the finding above'"></span>
                        </p>
                        <p class="font-franklin text-xs font-semibold tracking-[0.08em] text-muted mb-2">COMMERCIAL LEASE AGREEMENT</p>
                        <p class="mb-3 text-ink/70" :class="!expanded && 'max-lg:hidden'">Between Riverside Holdings (“Landlord”) and Acme Property Holdings LLC (“Tenant”) for the office unit at 400 Riverside Ave, Suite 210.</p>
                        <div class="space-y-2 lg:space-y-1.5">
                            @foreach ($clauses as $n => [$title, $text])
                                <p data-clause="{{ $n }}" class="clause -mx-2 px-2 py-1" :class="[isClause('{{ $n }}') && 'is-active', !expanded && activeClause !== '{{ $n }}' && 'max-lg:hidden']">
                                    <span class="clause-mark font-franklin text-xs font-semibold mr-1 tabular-nums" :class="isClause('{{ $n }}') ? 'text-redline' : 'text-muted'">§{{ $n }}</span>
                                    <span class="font-semibold">{{ $title }}.</span> {{ $text }}
                                </p>
                            @endforeach
                        </div>
                        <button type="button" @click="expanded = !expanded" class="lg:hidden mt-3 font-franklin text-sm font-semibold underline underline-offset-4 decoration-ink/30"
                                x-text="expanded ? 'Show only the linked clause' : 'Show all 6 sections'">Show all 6 sections</button>
                    </div>

                    {{-- Margin: findings --}}
                    <div class="order-1 lg:order-none border-b lg:border-b-0 lg:border-l border-rule bg-paper/60 px-5 sm:px-6 py-6 text-sm lg:min-h-[360px]">

                        {{-- Risks --}}
                        <div role="tabpanel" id="panel-risks" aria-labelledby="tab-risks" data-panel="risks" x-show="tab === 'risks'"
                             x-transition:enter="panel-enter" x-transition:enter-start="panel-from" x-transition:enter-end="">
                            <p class="text-muted mb-3">3 risks flagged</p>
                            <ul class="space-y-2">
                                @foreach ($risks as $risk)
                                    <li>
                                        <button type="button" @click="pick('{{ $risk['key'] }}')" :aria-pressed="(selected.risks === '{{ $risk['key'] }}').toString()"
                                                class="w-full text-left p-3 -mx-3 transition-colors duration-150 hover:bg-white focus-visible:outline-ink"
                                                :class="selected.risks === '{{ $risk['key'] }}' && 'bg-white shadow-[0_1px_0_#e2ddd3,0_0_0_1px_#e2ddd3]'">
                                            <span data-anchor="{{ $risk['key'] }}" class="flex items-start justify-between gap-3">
                                                <span class="font-semibold text-ink leading-snug">{{ $risk['title'] }}</span>
                                                <span class="shrink-0 inline-flex items-center gap-1.5 text-xs font-medium {{ $risk['severity'] === 'High' ? 'text-redline' : 'text-muted' }}">
                                                    <span class="w-1.5 h-1.5 {{ ['High' => 'bg-redline', 'Medium' => 'bg-tab-risk', 'Low' => 'bg-muted/50'][$risk['severity']] }}" aria-hidden="true"></span>{{ $risk['severity'] }}
                                                </span>
                                            </span>
                                            <span class="block mt-1 text-xs text-muted">{{ $risk['ref'] }} {{ $clauses[ltrim($risk['ref'], '§')][0] }}</span>
                                            <span class="reveal grid" :class="selected.risks === '{{ $risk['key'] }}' ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'" :aria-hidden="(selected.risks !== '{{ $risk['key'] }}').toString()">
                                                <span class="overflow-hidden"><span class="block pt-2 text-muted leading-relaxed">{{ $risk['reason'] }}</span></span>
                                            </span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Deadlines --}}
                        <div role="tabpanel" id="panel-deadlines" aria-labelledby="tab-deadlines" data-panel="deadlines" x-show="tab === 'deadlines'" x-cloak
                             x-transition:enter="panel-enter" x-transition:enter-start="panel-from" x-transition:enter-end="">
                            <button type="button" @click="pick('renewal')" class="block w-full text-left focus-visible:outline-ink" :aria-pressed="(selected.deadlines === 'renewal').toString()">
                                <span data-anchor="renewal" class="block text-muted">Lease renewal notice · §15</span>
                                <span class="block mt-2 text-[5.5rem] leading-[0.85] font-semibold tracking-[-0.035em] text-tab-deadline tabular-nums">Dec 1</span>
                                <span class="block mt-2 text-lg font-semibold tabular-nums">2026</span>
                                <span class="block mt-3 text-muted leading-relaxed">Written renewal notice is due at least 90 days before the March 1, 2027 expiration.</span>
                            </button>
                            <button type="button" @click="pick('rent')" :aria-pressed="(selected.deadlines === 'rent').toString()"
                                    class="mt-6 pt-4 border-t border-rule block w-full text-left focus-visible:outline-ink">
                                <span data-anchor="rent" class="flex justify-between gap-3"><span class="font-semibold">Rent due date</span><span class="text-xs text-muted">Recurring · §4</span></span>
                                <span class="block mt-1 text-muted">The 1st of every month.</span>
                            </button>
                            <button type="button" @click="pick('inspection')" :aria-pressed="(selected.deadlines === 'inspection').toString()"
                                    class="mt-4 pt-4 border-t border-rule block w-full text-left focus-visible:outline-ink">
                                <span data-anchor="inspection" class="flex justify-between gap-3"><span class="font-semibold">Landlord inspection notice window</span><span class="shrink-0 text-xs text-muted">§18</span></span>
                                <span class="block mt-1 text-muted">48 hours notice, up to twice a year.</span>
                            </button>
                        </div>

                        {{-- Tasks --}}
                        <div role="tabpanel" id="panel-tasks" aria-labelledby="tab-tasks" data-panel="tasks" x-show="tab === 'tasks'" x-cloak
                             x-transition:enter="panel-enter" x-transition:enter-start="panel-from" x-transition:enter-end="">
                            <p class="text-muted mb-3">Created from a flagged deadline, in one click</p>
                            <div class="bg-white p-4 shadow-[0_0_0_1px_#e2ddd3]">
                                <div data-anchor="task" class="flex gap-3">
                                    <span class="mt-0.5 w-4 h-4 shrink-0 border-[1.5px] border-ink/40" aria-hidden="true"></span>
                                    <div>
                                        <p class="font-semibold leading-snug">Lease renewal notice deadline</p>
                                        <p class="mt-1 text-muted">Written renewal notice must be given at least 90 days before the March 1, 2027 expiration.</p>
                                    </div>
                                </div>
                                <dl class="mt-4 pt-3 border-t border-rule grid grid-cols-2 gap-y-2 text-xs">
                                    <dt class="text-muted">Due</dt><dd class="font-medium tabular-nums">Dec 1, 2026</dd>
                                    <dt class="text-muted">Priority</dt><dd class="font-medium text-redline">High</dd>
                                    <dt class="text-muted">Source</dt><dd class="font-medium">§15 · Doc 1</dd>
                                </dl>
                            </div>
                        </div>

                        {{-- Research --}}
                        <div role="tabpanel" id="panel-research" aria-labelledby="tab-research" data-panel="research" x-show="tab === 'research'" x-cloak
                             x-transition:enter="panel-enter" x-transition:enter-start="panel-from" x-transition:enter-end="">
                            <p class="font-semibold text-ink leading-snug">“What liabilities does the tenant assume?”</p>
                            <p class="mt-3 text-muted leading-relaxed">Primarily insurance, timely rent payment, and interior maintenance. Supporting points:</p>
                            <ul class="mt-3 space-y-1">
                                @foreach ([['insurance', '§9', 'At least $1,000,000 in general liability cover for the full term.'], ['rentLiability', '§4', 'A 5% late penalty after only a 5-day grace period.'], ['interior', '§7', 'Interior maintenance and minor repairs.'], ['terminationRisk', '§12', 'No delivery method is defined for termination notice, which could invite a dispute.']] as [$key, $ref, $text])
                                    <li>
                                        <button type="button" @click="pick('{{ $key }}')" :aria-pressed="(selected.research === '{{ $key }}').toString()"
                                                class="w-full text-left p-2 -mx-2 grid grid-cols-[2rem_1fr] gap-1 transition-colors duration-150 hover:bg-white focus-visible:outline-ink"
                                                :class="selected.research === '{{ $key }}' && 'bg-white shadow-[0_0_0_1px_#e2ddd3]'">
                                            <span data-anchor="{{ $key }}" class="text-xs font-semibold text-muted pt-0.5 tabular-nums">{{ $ref }}</span>
                                            <span class="text-ink/85 leading-snug">{{ $text }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="mt-4 text-xs text-muted">Answered only from this matter's documents.</p>
                        </div>
                    </div>
                </div>

                <footer class="px-5 sm:px-8 py-3 border-t border-rule text-xs text-muted">
                    AI findings are review assistance for a qualified legal professional, not legal advice.
                </footer>

                {{-- Leader line: clause → finding --}}
                <svg class="pointer-events-none absolute inset-0 w-full h-full overflow-visible hidden lg:block" aria-hidden="true">
                    <g x-show="leader.visible" class="text-redline">
                        <path x-ref="leaderPath" :d="leader.d" pathLength="1" fill="none" stroke="currentColor" stroke-width="1.25"/>
                        <circle x-ref="dotStart" class="leader-dot" :cx="leader.x1" :cy="leader.y1" r="2.5" fill="currentColor"/>
                        <circle x-ref="dotEnd" class="leader-dot leader-dot-end" :cx="leader.x2" :cy="leader.y2" r="2.5" fill="currentColor"/>
                    </g>
                </svg>
            </article>
        </div>
    </div>
</section>
