<x-app-layout title="Clients">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Clients">
            <x-slot:meta><span class="tabular-nums">{{ $clients->total() }} {{ Str::plural('client', $clients->total()) }}{{ $search ? ' matching “' . $search . '”' : '' }}</span></x-slot:meta>
            <x-slot:actions>
                <a href="{{ route('clients.create') }}" class="btn btn-primary"><x-glyph name="plus" class="w-4 h-4" /> New client</a>
            </x-slot:actions>
        </x-page-header>

        <form method="GET" action="{{ route('clients.index') }}" class="mb-6 flex gap-3 max-w-xl">
            <div class="relative flex-1">
                <x-glyph name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-muted" />
                <label for="client-search" class="sr-only">Search clients</label>
                <input id="client-search" type="search" name="search" value="{{ $search }}" placeholder="Name, organization or email" class="field h-10 pl-9">
            </div>
            @if ($search)<a href="{{ route('clients.index') }}" class="btn btn-quiet h-10">Clear</a>@endif
        </form>

        @if ($clients->isEmpty())
            <x-empty-state :title="$search ? 'No clients match' : 'No clients yet'" icon="people">
                @if ($search) Try a different name or email. @else Add a client to open matters for them. @endif
            </x-empty-state>
        @else
            <div class="border-t border-ink">
                <div class="hidden md:grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_7rem] gap-4 py-2.5 border-b border-rule text-[13px] font-semibold text-muted">
                    <span>Name</span><span>Organization</span><span>Email</span><span class="text-right">Active matters</span>
                </div>
                <ul>
                    @foreach ($clients as $client)
                        <li class="group relative grid gap-x-4 gap-y-0.5 py-3.5 border-b border-rule md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_7rem] md:items-center hover:bg-white/70 transition-colors duration-150">
                            <a href="{{ route('clients.show', $client) }}" class="truncate text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">{{ $client->name }}</a>
                            <span class="truncate text-sm text-muted">{{ $client->organization ?? '—' }}</span>
                            <span class="truncate text-sm text-muted">{{ $client->email ?? '—' }}</span>
                            <span class="hidden md:block text-sm text-right tabular-nums">{{ $client->active_matters_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-6">{{ $clients->links() }}</div>
        @endif
    </div>
</x-app-layout>
