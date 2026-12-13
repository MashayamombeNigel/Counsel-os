<x-app-layout :title="$client->name">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header :title="$client->name" :back="route('clients.index')" back-label="Clients">
            @if ($client->organization)
                <x-slot:meta><span>{{ $client->organization }}</span></x-slot:meta>
            @endif
            <x-slot:actions>
                <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary"><x-glyph name="pen" class="w-4 h-4" /> Edit</a>
                <a href="{{ route('matters.create', ['client_id' => $client->id]) }}" class="btn btn-primary"><x-glyph name="plus" class="w-4 h-4" /> New matter</a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-[minmax(0,1fr)] gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-12">
                <section>
                    <div class="section-head">
                        <h2 class="section-title">Matters</h2>
                        <span class="text-sm text-muted tabular-nums">{{ $matters->count() }}</span>
                    </div>
                    @if ($matters->isEmpty())
                        <x-empty-state title="No matters yet" icon="folder">
                            <a href="{{ route('matters.create', ['client_id' => $client->id]) }}" class="link">Open a matter</a> for {{ $client->name }}.
                        </x-empty-state>
                    @else
                        <ul>
                            @foreach ($matters as $matter)
                                <li class="group relative flex items-center justify-between gap-4 py-3.5 border-b border-rule last:border-b-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('matters.show', $matter) }}" class="block truncate text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">{{ $matter->title }}</a>
                                        <p class="mt-0.5 text-sm text-muted">{{ $matter->practice_area ?? 'No practice area' }}</p>
                                    </div>
                                    <x-matter-status-badge :status="$matter->status" />
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section>
                    <div class="section-head"><h2 class="section-title">Recent documents</h2></div>
                    @if ($recentDocuments->isEmpty())
                        <p class="text-[15px] text-muted">No documents uploaded for this client's matters yet.</p>
                    @else
                        <ul>
                            @foreach ($recentDocuments as $document)
                                <li class="group relative flex items-center gap-3 py-3 border-b border-rule last:border-b-0">
                                    <x-glyph name="doc" class="w-5 h-5 text-muted" />
                                    <a href="{{ route('documents.show', $document) }}" class="min-w-0 flex-1 truncate text-[15px] group-hover:text-ox after:absolute after:inset-0">{{ $document->original_name }}</a>
                                    <x-document-processing-badge :status="$document->processing_status" />
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <aside class="lg:col-span-4">
                <div class="section-head"><h2 class="section-title">Contact</h2></div>
                <dl class="grid grid-cols-[6.5rem_minmax(0,1fr)] gap-y-2.5 text-sm">
                    <dt class="text-muted">Email</dt>
                    <dd class="[overflow-wrap:anywhere]">@if ($client->email)<a href="mailto:{{ $client->email }}" class="link">{{ $client->email }}</a>@else — @endif</dd>
                    <dt class="text-muted">Phone</dt><dd>{{ $client->phone ?? '—' }}</dd>
                    <dt class="text-muted">Address</dt><dd class="whitespace-pre-line">{{ $client->address ?? '—' }}</dd>
                </dl>
                @if ($client->notes)
                    <div class="section-head mt-10"><h2 class="section-title">Notes</h2></div>
                    <p class="text-[15px] leading-relaxed whitespace-pre-line">{{ $client->notes }}</p>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
