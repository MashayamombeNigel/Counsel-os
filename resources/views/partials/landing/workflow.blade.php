@php
    // Each step cites the matching entry in the Riverside demo matter's log (see hero).
    $opened = now()->subDays(6);
    $steps = [
        ['Open a matter', 'One binder per client matter, so every document, finding, and task stays in its place.', $opened, 'Matter opened for Acme Property Holdings'],
        ['Upload the document', 'Drop in a PDF or Word file. Text is extracted and analyzed in the background.', $opened->copy()->addDay(), 'Lease uploaded · 82 KB PDF'],
        ['Review the findings', 'A summary, key parties, risks by severity, obligations by party, and dated deadlines, each citing its clause.', $opened->copy()->addDays(2), '3 risks, 3 obligations, 3 deadlines'],
        ['Act on them', 'Turn a deadline into a tracked task in one click, or ask a question answered from the matter itself.', $opened->copy()->addDays(3), 'Task created from the §15 deadline'],
    ];
@endphp

<section id="how-it-works" class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 pt-24 lg:pt-32 pb-20 lg:pb-28">
    <div class="grid lg:grid-cols-12 gap-x-12 gap-y-6 mb-14 lg:mb-16">
        <h2 class="lg:col-span-5 text-4xl sm:text-5xl font-semibold tracking-[-0.03em] leading-[1.05] text-balance">
            From upload to tracked work.
        </h2>
        <p class="lg:col-span-6 lg:col-start-7 text-lg text-muted leading-relaxed max-w-[52ch] self-end">
            The binder above is the real demo matter. This is how every matter gets there.
        </p>
    </div>

    <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-x-10 gap-y-12">
        @foreach ($steps as $i => [$title, $text, $date, $entry])
            <li class="border-t-2 border-ink pt-5 flex flex-col">
                <h3 class="text-xl font-semibold tracking-[-0.01em]"><span class="text-ox tabular-nums mr-2">{{ $i + 1 }}</span>{{ $title }}</h3>
                <p class="mt-2 text-muted leading-relaxed max-w-[34ch]">{{ $text }}</p>
                <p class="mt-auto pt-6 grid grid-cols-[3.5rem_1fr] gap-3 text-sm">
                    <time datetime="{{ $date->toDateString() }}" class="text-muted tabular-nums">{{ $date->format('M j') }}</time>
                    <span>{{ $entry }}</span>
                </p>
            </li>
        @endforeach
    </ol>
</section>
