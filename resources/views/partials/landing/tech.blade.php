@php
    $facts = [
        ['Stack', 'Laravel 12, PostgreSQL, Blade, Tailwind, Alpine.js'],
        ['AI', 'Gemini 2.5 Flash, called directly; analysis runs as queued background jobs'],
        ['Tests', 'Pest suite, run against Postgres in CI on every push'],
        ['Source', 'Open source, full commit history on GitHub'],
        ['Safety', 'A not-legal-advice disclaimer on every AI output, in the prompts and the UI'],
    ];
@endphp

<section id="built" class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-20 lg:py-28 grid lg:grid-cols-12 gap-x-12 gap-y-10">
    <div class="lg:col-span-4">
        <h2 class="text-3xl sm:text-4xl font-semibold tracking-[-0.03em] leading-[1.05]">How it's built.</h2>
        <p class="mt-5 text-muted leading-relaxed max-w-[38ch]">
            CounselOS is a solo-built, open-source project. No customer logos here, just what you can check yourself.
        </p>
        <a href="https://github.com/MashayamombeNigel/Counsel-os" rel="noopener" class="press mt-6 inline-flex items-center gap-2 h-11 px-4 border border-ink/25 font-medium hover:border-ink">
            View the source on GitHub
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M5 11L11 5M6 5h5v5"/></svg>
        </a>
    </div>
    <dl class="lg:col-span-7 lg:col-start-6 border-t border-ink">
        @foreach ($facts as [$k, $v])
            <div class="grid sm:grid-cols-[10rem_1fr] gap-x-6 gap-y-1 py-4 border-b border-rule">
                <dt class="text-sm font-semibold text-muted">{{ $k }}</dt>
                <dd>{{ $v }}</dd>
            </div>
        @endforeach
    </dl>
</section>
