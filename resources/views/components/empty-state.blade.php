@props(['title', 'icon' => null])

<div {{ $attributes->merge(['class' => 'border border-dashed border-rule px-6 py-10 text-center']) }}>
    @if ($icon)
        <x-glyph :name="$icon" class="w-6 h-6 mx-auto mb-3 text-muted" />
    @endif
    <p class="text-[15px] font-semibold">{{ $title }}</p>
    @if (trim($slot))
        <div class="mt-1.5 text-sm text-muted max-w-[46ch] mx-auto">{{ $slot }}</div>
    @endif
</div>
