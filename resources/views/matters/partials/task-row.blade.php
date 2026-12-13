@php
    $done = $task->status === 'done';
    $days = $task->due_date ? (int) $today->diffInDays($task->due_date, false) : null;
    $priority = ['high' => ['High', 'bg-redline'], 'medium' => ['Medium', 'bg-tab-risk'], 'low' => ['Low', 'bg-muted/40']][$task->priority] ?? null;
@endphp
<li class="flex items-start gap-4 py-3.5 border-b border-rule last:border-b-0">
    <form method="POST" action="{{ route('tasks.update', $task) }}" class="shrink-0" x-data="busyForm" @submit="submit($event)">
        @csrf
        @method('PATCH')
        <input type="hidden" name="return" value="back">
        <input type="hidden" name="status" value="{{ $done ? 'open' : 'done' }}">
        <input type="hidden" name="priority" value="{{ $task->priority }}">
        <input type="hidden" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}">
        <button :disabled="busy" title="{{ $done ? 'Reopen' : 'Mark done' }}"
                class="group/check mt-0.5 w-5 h-5 border flex items-center justify-center transition-colors duration-150
                       {{ $done ? 'bg-tab-task border-tab-task text-white' : 'border-ink/30 bg-white text-transparent hover:border-tab-task hover:text-tab-task' }}">
            <x-glyph name="check" class="w-3.5 h-3.5" />
            <span class="sr-only">{{ $done ? 'Reopen' : 'Mark done' }}: {{ $task->title }}</span>
        </button>
    </form>
    <div class="min-w-0 flex-1">
        <p class="text-[15px] font-semibold leading-snug {{ $done ? 'line-through decoration-muted/60 text-muted font-medium' : '' }}">{{ $task->title }}</p>
        @if ($task->description && ! $done)
            <p class="mt-0.5 text-sm text-muted line-clamp-2 max-w-[70ch]">{{ $task->description }}</p>
        @endif
        <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-muted">
            @if ($task->due_date)
                <span class="tabular-nums {{ ! $done && $days < 0 ? 'text-redline font-medium' : '' }}">
                    Due {{ $task->due_date->format('M j, Y') }}@if (! $done && $days < 0) · {{ abs($days) }} {{ Str::plural('day', abs($days)) }} overdue @elseif (! $done && $days === 0) · today @endif
                </span>
            @endif
            @if ($priority && ! $done)
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 {{ $priority[1] }}" aria-hidden="true"></span>{{ $priority[0] }} priority</span>
            @endif
            @if ($task->source_document_id)
                <a href="{{ route('documents.show', $task->source_document_id) }}" class="link">From document</a>
            @endif
        </p>
    </div>
</li>
