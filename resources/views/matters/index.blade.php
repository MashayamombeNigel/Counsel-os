@php $filtered = $currentStatus || $currentClientId || $currentSearch; @endphp

<x-app-layout title="Matters">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Matters">
            <x-slot:meta>
                <span class="tabular-nums">{{ $matters->total() }} {{ Str::plural('matter', $matters->total()) }}{{ $filtered ? ' match your filters' : '' }}</span>
            </x-slot:meta>
            <x-slot:actions>
                <a href="{{ route('matters.create') }}" class="btn btn-primary"><x-glyph name="plus" class="w-4 h-4" /> New matter</a>
            </x-slot:actions>
        </x-page-header>

        <form method="GET" action="{{ route('matters.index') }}" class="mb-6 flex flex-col gap-3 md:flex-row md:items-center" x-ref="filters">
            <div class="relative flex-1">
                <x-glyph name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-muted" />
                <label for="matter-search" class="sr-only">Search matter titles</label>
                <input id="matter-search" type="search" name="search" value="{{ $currentSearch }}" placeholder="Search matter titles" class="field h-10 pl-9">
            </div>
            <label for="status-filter" class="sr-only">Status</label>
            <select id="status-filter" name="status" class="field h-10 md:w-48" onchange="this.form.requestSubmit()">
                <option value="">All statuses</option>
                @foreach (['open' => 'Open', 'in_review' => 'In review', 'waiting_client' => 'Waiting client', 'closed' => 'Closed'] as $value => $label)
                    <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="client-filter" class="sr-only">Client</label>
            <select id="client-filter" name="client" class="field h-10 md:w-56" onchange="this.form.requestSubmit()">
                <option value="">All clients</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) $currentClientId === (string) $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-secondary h-10 md:hidden">Apply</button>
            @if ($filtered)
                <a href="{{ route('matters.index') }}" class="btn btn-quiet h-10">Clear</a>
            @endif
        </form>

        @if ($matters->isEmpty())
            <x-empty-state :title="$filtered ? 'No matters match' : 'No matters yet'" icon="folder">
                @if ($filtered)
                    Try another status or client, or <a href="{{ route('matters.index') }}" class="link">clear the filters</a>.
                @else
                    A matter holds a client's documents, findings, tasks and research. <a href="{{ route('matters.create') }}" class="link">Open your first one</a>.
                @endif
            </x-empty-state>
        @else
            <div class="border-t border-ink">
                <div class="hidden md:grid grid-cols-[minmax(0,1fr)_8.5rem_11rem_6rem_7rem] gap-4 py-2.5 border-b border-rule text-[13px] font-semibold text-muted">
                    <span>Matter</span><span>Status</span><span>Practice area</span><span class="text-right">Open tasks</span><span class="text-right">Opened</span>
                </div>
                <ul>
                    @foreach ($matters as $matter)
                        @php $opened = $matter->opened_at ? \Illuminate\Support\Carbon::createFromTimestamp($matter->opened_at) : $matter->created_at; @endphp
                        <li class="group relative grid gap-x-4 gap-y-1 py-3.5 border-b border-rule md:grid-cols-[minmax(0,1fr)_8.5rem_11rem_6rem_7rem] md:items-center hover:bg-white/70 transition-colors duration-150">
                            <div class="min-w-0">
                                <a href="{{ route('matters.show', $matter) }}" class="block truncate text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">{{ $matter->title }}</a>
                                <p class="mt-0.5 truncate text-sm text-muted">{{ $matter->client->name }}</p>
                            </div>
                            <x-matter-status-badge :status="$matter->status" />
                            <span class="hidden md:block truncate text-sm text-muted">{{ $matter->practice_area ?? '—' }}</span>
                            <span class="hidden md:block text-sm text-right tabular-nums">{{ $matter->open_tasks_count }}</span>
                            <span class="hidden md:block text-sm text-right text-muted tabular-nums">{{ $opened->format('M j, Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-6">{{ $matters->links() }}</div>
        @endif
    </div>
</x-app-layout>
