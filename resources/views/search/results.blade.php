@php
    $total = $term ? $results['clients']->count() + $results['matters']->count() + $results['documents']->count() : 0;
@endphp

<x-app-layout title="Search">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Search" />

        <form method="GET" action="{{ route('search') }}" role="search" class="relative max-w-2xl mb-10">
            <x-glyph name="search" class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-muted" />
            <label for="search-q" class="sr-only">Search matters, clients and document text</label>
            <input id="search-q" type="search" name="q" value="{{ $term }}" autofocus placeholder="Search matters, clients and document text"
                   class="field h-12 pl-11 text-base">
        </form>

        @if (! $term)
            <x-empty-state title="Search everything in your workspace" icon="search">
                Matter titles, client names, and the full text of every extracted document.
            </x-empty-state>
        @elseif ($total === 0)
            <x-empty-state title="No matches for “{{ $term }}”" icon="search">Try a client name, a clause word such as “termination”, or part of a matter title.</x-empty-state>
        @else
            <p class="text-sm text-muted mb-8 tabular-nums">{{ $total }} {{ Str::plural('result', $total) }} for “{{ $term }}”</p>

            <div class="max-w-[900px] space-y-12">
                @if ($results['documents']->isNotEmpty())
                    <section>
                        <div class="section-head"><h2 class="section-title">Documents</h2><span class="text-sm text-muted tabular-nums">{{ $results['documents']->count() }}</span></div>
                        <ul>
                            @foreach ($results['documents'] as $document)
                                <li class="group relative py-3.5 border-b border-rule last:border-b-0">
                                    <a href="{{ route('documents.show', $document) }}" class="flex items-center gap-2 text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">
                                        <x-glyph name="doc" class="w-4 h-4 text-muted" /> <span class="truncate">{{ $document->original_name }}</span>
                                    </a>
                                    <p class="mt-0.5 text-sm text-muted truncate">{{ $document->matter->title }}</p>
                                    @if ($document->safe_snippet)
                                        <p class="mt-2 font-lease text-[15px] leading-relaxed text-ink/85 [&_mark]:bg-[#fbe7ea] [&_mark]:text-ink [&_mark]:px-0.5">{!! $document->safe_snippet !!}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($results['matters']->isNotEmpty())
                    <section>
                        <div class="section-head"><h2 class="section-title">Matters</h2><span class="text-sm text-muted tabular-nums">{{ $results['matters']->count() }}</span></div>
                        <ul>
                            @foreach ($results['matters'] as $matter)
                                <li class="group relative flex items-center justify-between gap-4 py-3.5 border-b border-rule last:border-b-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('matters.show', $matter) }}" class="block truncate text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">{{ $matter->title }}</a>
                                        <p class="mt-0.5 text-sm text-muted">{{ $matter->client->name }}</p>
                                    </div>
                                    <x-matter-status-badge :status="$matter->status" />
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($results['clients']->isNotEmpty())
                    <section>
                        <div class="section-head"><h2 class="section-title">Clients</h2><span class="text-sm text-muted tabular-nums">{{ $results['clients']->count() }}</span></div>
                        <ul>
                            @foreach ($results['clients'] as $client)
                                <li class="group relative py-3.5 border-b border-rule last:border-b-0">
                                    <a href="{{ route('clients.show', $client) }}" class="block text-[15px] font-semibold group-hover:text-ox after:absolute after:inset-0">{{ $client->name }}</a>
                                    @if ($client->organization)<p class="mt-0.5 text-sm text-muted">{{ $client->organization }}</p>@endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
