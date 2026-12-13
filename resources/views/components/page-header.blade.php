@props(['title', 'back' => null, 'backLabel' => null])

<header {{ $attributes->merge(['class' => 'mb-8']) }}>
    @if ($back)
        <a href="{{ $back }}" class="group inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink mb-3 max-w-full">
            <x-glyph name="arrow-left" class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-0.5 motion-reduce:transition-none" />
            <span class="truncate">{{ $backLabel }}</span>
        </a>
    @endif
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-[1.75rem] leading-[1.15] [overflow-wrap:anywhere] font-semibold tracking-[-0.025em] text-balance">{{ $title }}</h1>
            @isset($meta)
                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted">{{ $meta }}</div>
            @endisset
        </div>
        @isset($actions)
            <div class="flex flex-wrap items-center gap-2 shrink-0">{{ $actions }}</div>
        @endisset
    </div>
</header>
