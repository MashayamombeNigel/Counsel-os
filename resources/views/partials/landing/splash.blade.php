{{--
    Splash: the binder's closed cover. Shown once per browser session, only
    with JS (html.splash-active is set by the inline head script). Opening it
    collapses the cover into the hero's cover column, so the splash becomes the
    hero rather than disappearing on top of it.
--}}
<div id="splash" x-data="splash" role="dialog" aria-modal="true" aria-labelledby="splash-name"
     @keydown.enter.window.prevent="open()" @keydown.escape.window="open()"
     class="fixed inset-0 z-[100] bg-ox text-white">

    <div class="splash-content relative h-full flex flex-col">
        {{-- Exhibit tabs peeking from the fore-edge --}}
        <div class="absolute right-0 top-1/2 -translate-y-1/2 hidden sm:flex flex-col gap-1.5" aria-hidden="true">
            @foreach (['bg-tab-risk', 'bg-tab-deadline', 'bg-tab-task', 'bg-tab-research'] as $i => $tab)
                <span class="splash-tab block w-3 h-16 {{ $tab }}" style="--d: {{ 900 + $i * 70 }}ms"></span>
            @endforeach
        </div>

        <div class="flex-1 flex flex-col items-center justify-center px-6 text-center">
            <img src="{{ asset('images/logo/mark-white.png') }}" alt="" width="72" height="72" class="splash-mark w-16 h-16 sm:w-[72px] sm:h-[72px] object-contain">

            <p id="splash-name" class="mt-7 text-[3.25rem] sm:text-7xl lg:text-[6rem] leading-none font-semibold tracking-[-0.04em]" aria-label="CounselOS">
                @foreach (str_split('CounselOS') as $i => $char)<span class="splash-mask" aria-hidden="true"><span class="splash-char" style="--d: {{ 260 + $i * 34 }}ms">{{ $char }}</span></span>@endforeach
            </p>

            <span class="splash-rule mt-8 block h-px w-48 bg-white/40" aria-hidden="true"></span>

            <p class="splash-fade mt-6 text-lg text-white/80 max-w-[34ch]" style="--d: 980ms">
                Matter intelligence for small legal teams.
            </p>

            <button type="button" x-ref="cta" @click="open()"
                    class="splash-fade splash-cta group press mt-10 inline-flex items-center gap-3 h-14 pl-7 pr-5 bg-white text-ox-deep font-semibold text-base hover:bg-paper focus-visible:outline-white"
                    style="--d: 1120ms">
                Open the binder
                <span class="inline-flex items-center justify-center w-8 h-8 bg-ox text-white transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                </span>
            </button>
        </div>

        <p class="splash-fade pb-8 text-center text-xs text-white/60" style="--d: 1300ms">
            Press <kbd class="font-sans font-semibold text-white/85">Enter</kbd> to open
        </p>
    </div>
</div>
