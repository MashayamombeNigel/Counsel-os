@props(['item', 'showMatter' => true])

@php
    $kinds = [
        'task' => ['Task', 'bg-tab-task'],
        'deadline' => ['Deadline', 'bg-tab-deadline'],
        'risk' => ['Risk', 'bg-tab-risk'],
        'document' => ['Document', 'bg-ink'],
    ];
    [$kindLabel, $tone] = $kinds[$item['kind']];
    $task = $item['task'];
@endphp

<li class="group relative flex items-start gap-4 py-3.5 border-b border-rule last:border-b-0">
    <span class="mt-1.5 w-2 h-2 shrink-0 {{ $tone }}" aria-hidden="true"></span>
    <div class="min-w-0 flex-1">
        <a href="{{ $item['url'] }}" class="block text-[15px] font-semibold leading-snug hover:text-ox after:absolute after:inset-0">
            <span class="sr-only">{{ $kindLabel }}: </span>{{ $item['title'] }}
        </a>
        <p class="mt-0.5 text-sm text-muted">
            <span class="{{ $item['urgent'] ? 'text-redline font-medium' : '' }}">{{ $item['meta'] }}</span>
            @if ($showMatter)
                <span aria-hidden="true"> · </span>{{ $item['matter']->title }}
            @endif
        </p>
    </div>
    @if ($task)
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="relative z-10 shrink-0" x-data="busyForm" @submit="submit($event)">
            @csrf
            @method('PATCH')
            <input type="hidden" name="return" value="back">
            <input type="hidden" name="status" value="done">
            <input type="hidden" name="priority" value="{{ $task->priority }}">
            <input type="hidden" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}">
            <button class="btn btn-secondary btn-sm" :disabled="busy">
                <x-glyph name="check" class="w-4 h-4" /> Done
            </button>
        </form>
    @else
        <x-glyph name="arrow-right" class="relative mt-1 w-4 h-4 text-muted shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-ink motion-reduce:transition-none" />
    @endif
</li>
