@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'flex items-start gap-2 border border-rule bg-white px-3 py-2.5 text-sm text-ink']) }} role="status">
        <x-glyph name="check" class="w-4 h-4 mt-0.5 text-tab-task" />
        <span>{{ $status }}</span>
    </div>
@endif
