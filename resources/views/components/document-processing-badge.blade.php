@props(['status'])

@php
    $states = [
        'uploaded' => ['Uploaded', 'bg-muted/40'],
        'extracting' => ['Extracting text', 'bg-tab-deadline animate-pulse motion-reduce:animate-none'],
        'analysis_pending' => ['Ready for analysis', 'bg-tab-risk'],
        'analyzed' => ['Analyzed', 'bg-tab-task'],
        'failed' => ['Failed', 'bg-redline'],
    ];
    [$label, $tone] = $states[$status] ?? [str($status)->replace('_', ' ')->ucfirst(), 'bg-muted/40'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-[13px] font-medium whitespace-nowrap ' . ($status === 'failed' ? 'text-redline' : 'text-ink')]) }}>
    <span class="w-2 h-2 {{ $tone }}" aria-hidden="true"></span>{{ $label }}
</span>
