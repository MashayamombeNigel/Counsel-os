@if ($entries->isEmpty())
    <p class="text-[15px] text-muted">No activity recorded yet.</p>
@else
    <ol class="space-y-0">
        @foreach ($entries as $entry)
            <li class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-x-3 py-2 text-sm border-b border-rule/70 last:border-b-0">
                <time class="text-muted tabular-nums" datetime="{{ $entry->created_at->toIso8601String() }}">
                    {{ $entry->created_at->format('M j') }}
                    @if (! empty($withTime))<span class="block text-[12px]">{{ $entry->created_at->format('g:i A') }}</span>@endif
                </time>
                <span class="leading-snug [overflow-wrap:anywhere]">{{ $entry->description }}</span>
            </li>
        @endforeach
    </ol>
@endif
