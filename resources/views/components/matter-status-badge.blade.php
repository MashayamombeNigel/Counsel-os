@props(['status'])

@php
    // Square status marks, same vocabulary as the binder's severity markers.
    $tones = [
        'open' => 'bg-tab-task',
        'in_review' => 'bg-tab-risk',
        'waiting_client' => 'bg-tab-deadline',
        'closed' => 'bg-muted/40',
    ];
    $label = str($status)->replace('_', ' ')->ucfirst();
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-[13px] font-medium whitespace-nowrap ' . ($status === 'closed' ? 'text-muted' : 'text-ink')]) }}>
    <span class="w-2 h-2 {{ $tones[$status] ?? 'bg-muted/40' }}" aria-hidden="true"></span>{{ $label }}
</span>
