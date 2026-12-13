@php
    // The binder's index: what CounselOS produces for every analyzed document.
    $index = [
        ['Summary and key parties', 'Who is bound and what the document does, in a paragraph.', null],
        ['Risks, scored by severity', 'High, medium, and low, each with the reason and the clause it rests on.', 'bg-tab-risk'],
        ['Obligations by party', 'Who owes what, with a pointer back to the section.', null],
        ['Deadlines', 'Fixed dates and recurring windows, ready to become tasks.', 'bg-tab-deadline'],
        ['Tasks', 'Created from a deadline in one click, with the source document linked.', 'bg-tab-task'],
        ['Grounded research', "Plain-language questions answered only from the matter's own documents.", 'bg-tab-research'],
        ['Activity timeline', 'Every upload, status change, and AI action on the matter, in order.', null],
        ['Nothing silently stalls', 'Failed processing jobs surface in the admin panel and retry in one click.', null],
    ];
@endphp

<section id="findings" class="bg-white border-y border-rule">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-20 lg:py-28 grid lg:grid-cols-12 gap-x-12 gap-y-12">
        <div class="lg:col-span-4 lg:sticky lg:top-28 self-start">
            <h2 class="text-4xl sm:text-5xl font-semibold tracking-[-0.03em] leading-[1.05] text-balance">
                What's in every binder.
            </h2>
            <p class="mt-6 text-lg text-muted leading-relaxed max-w-[38ch]">
                Insight is only useful when it becomes work, so every finding stays tied to its clause and its matter.
            </p>
        </div>

        <ul class="lg:col-span-7 lg:col-start-6 border-t border-ink">
            @foreach ($index as [$title, $text, $tab])
                <li class="relative grid sm:grid-cols-[minmax(0,16rem)_1fr] gap-x-6 gap-y-1 py-6 border-b border-rule">
                    @if ($tab)<span class="absolute -top-px left-0 w-10 h-1.5 {{ $tab }}" aria-hidden="true"></span>@endif
                    <h3 class="text-lg font-semibold tracking-[-0.01em]">{{ $title }}</h3>
                    <p class="text-muted leading-relaxed">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
