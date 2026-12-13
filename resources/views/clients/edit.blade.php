<x-app-layout :title="'Edit ' . $client->name">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Edit client" :back="route('clients.show', $client)" :back-label="$client->name" />
        <form method="POST" action="{{ route('clients.update', $client) }}" class="max-w-2xl" x-data="busyForm" @submit="submit($event)">
            @csrf
            @method('PUT')
            @include('clients.partials.form', ['client' => $client])
            <div class="mt-8 pt-5 border-t border-rule flex justify-end gap-2">
                <a href="{{ route('clients.show', $client) }}" class="btn btn-quiet">Cancel</a>
                <button class="btn btn-primary" :disabled="busy">Save changes</button>
            </div>
        </form>

        @unless ($client->archived_at)
            <div class="max-w-2xl mt-14 border-t border-ink pt-3">
                <h2 class="section-title">Archive this client</h2>
                <p class="mt-1.5 text-sm text-muted max-w-[60ch]">Archived clients leave the client list and new-matter picker. Their matters and documents stay intact.</p>
                <form method="POST" action="{{ route('clients.archive', $client) }}" class="mt-4"
                      onsubmit="return confirm('Archive {{ addslashes($client->name) }}?')">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-secondary"><x-glyph name="archive" class="w-4 h-4" /> Archive client</button>
                </form>
            </div>
        @endunless
    </div>
</x-app-layout>
