<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="motion-safe:scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CounselOS | Every clause read. Every deadline tabbed.</title>
    <meta name="description" content="CounselOS reads the leases and contracts in a matter, flags risks, pulls out obligations and deadlines, and turns them into tasks, each one tied to the clause it came from. Built for small legal teams.">
    <meta name="theme-color" content="#561c17">

    {{-- Decide before first paint whether the splash shows (once per session, JS only). --}}
    <script>
        try {
            if (!sessionStorage.getItem('counselos-splash')) document.documentElement.classList.add('splash-active');
        } catch (e) {}
    </script>

    @include('partials.landing.landing-fonts')

    @vite(['resources/css/app.css', 'resources/js/landing.js', 'resources/js/app.js'])

    <style>
        :root {
            --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
            --ease-in-out: cubic-bezier(0.77, 0, 0.175, 1);
        }
        html { scroll-padding-top: 5rem; accent-color: #6e2620; }
        ::selection { background: #6e2620; color: #fbfaf6; }
        :focus-visible { outline: 2px solid currentColor; outline-offset: 3px; }
        [x-cloak] { display: none !important; }

        /* Pressable feedback */
        .press { transition: transform 160ms var(--ease-out), background-color 150ms ease, color 150ms ease, border-color 150ms ease; -webkit-tap-highlight-color: transparent; }
        .press:active { transform: scale(0.97); }

        /* Intro: the processing log prints itself, line by line. */
        @keyframes print-line { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }
        .log-line { opacity: 0; animation: print-line 320ms var(--ease-out) forwards; animation-delay: var(--d, 0ms); }

        /* The page slides out from under the cover once. */
        @keyframes page-in { from { opacity: 0; transform: translateX(-24px); } to { opacity: 1; transform: none; } }
        .page-in { animation: page-in 700ms var(--ease-out) both; }

        /* Redline: a highlight sweeps across the active clause. */
        .clause { background-image: linear-gradient(rgba(200, 16, 46, 0.09), rgba(200, 16, 46, 0.09)); background-repeat: no-repeat; background-size: 0% 100%; transition: background-size 450ms var(--ease-out), color 200ms ease; }
        .clause.is-active { background-size: 100% 100%; }
        .clause .clause-mark { transition: color 200ms ease, border-color 200ms ease; }

        /* Leader line draws from clause to finding. */
        @keyframes draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
        .leader-draw { stroke-dasharray: 1; animation: draw 420ms var(--ease-out) both; }
        @keyframes dot-in { from { opacity: 0; transform: scale(0.6); } to { opacity: 1; transform: none; } }
        .leader-dot { transform-box: fill-box; transform-origin: center; animation: dot-in 200ms var(--ease-out) both; }
        .leader-dot-end { animation-delay: 380ms; }

        /* Risk reasons expand in place instead of snapping open. */
        .reveal { transition: grid-template-rows 200ms var(--ease-out), opacity 200ms ease; }

        /* Panel swaps: short crossfade, blur bridges the two states. */
        .panel-enter { transition: opacity 200ms ease, filter 200ms ease, transform 200ms var(--ease-out); }
        .panel-from { opacity: 0; filter: blur(2px); transform: translateY(4px); }

        /* ---------- Splash: the binder's closed cover ---------- */
        #splash { display: none; }
        .splash-active #splash, #splash.is-opening { display: block; }
        .splash-active { overflow: hidden; }
        /* Hold the hero's own entrance until the cover opens. */
        .splash-active .log-line, .splash-active .page-in { animation-play-state: paused; }

        @keyframes splash-mark { from { clip-path: inset(100% 0 0 0); transform: translateY(8px) scale(0.96); } to { clip-path: inset(0); transform: none; } }
        .splash-mark { animation: splash-mark 650ms var(--ease-out) both; }

        .splash-mask { display: inline-block; overflow: hidden; padding-bottom: 0.08em; margin-bottom: -0.08em; vertical-align: bottom; }
        @keyframes splash-char { from { transform: translateY(105%); } to { transform: none; } }
        .splash-char { display: inline-block; animation: splash-char 700ms var(--ease-out) both; animation-delay: var(--d); }

        @keyframes splash-rule { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .splash-rule { transform-origin: center; animation: splash-rule 600ms var(--ease-in-out) 780ms both; }

        @keyframes splash-fade { from { opacity: 0; transform: translateY(8px); filter: blur(3px); } to { opacity: 1; transform: none; filter: blur(0); } }
        .splash-fade { animation: splash-fade 600ms var(--ease-out) both; animation-delay: var(--d); }

        @keyframes splash-tab { from { transform: translateX(100%); } to { transform: none; } }
        .splash-tab { animation: splash-tab 500ms var(--ease-out) both; animation-delay: var(--d); }

        /* Opening: content leaves fast, then the cover folds into the hero's cover column. */
        #splash.is-opening .splash-content { opacity: 0; transform: scale(0.98); transition: opacity 180ms ease, transform 180ms ease; }
        #splash.is-opening.to-cover { clip-path: inset(0 58.3333% 0 0); transition: clip-path 700ms var(--ease-in-out) 120ms; }
        #splash.is-opening.to-top { transform: translateY(-100%); transition: transform 600ms var(--ease-in-out) 120ms; }
        #splash { clip-path: inset(0); }
        #splash.is-done { opacity: 0; transition: opacity 260ms ease; }

        @media (prefers-reduced-motion: reduce) {
            .splash-mark, .splash-char, .splash-rule, .splash-fade, .splash-tab { animation: none; }
            #splash.is-opening.to-cover, #splash.is-opening.to-top { clip-path: inset(0); transform: none; opacity: 0; transition: opacity 200ms ease; }
            .log-line, .page-in { animation: none; opacity: 1; transform: none; }
            .clause { transition: none; }
            .leader-draw, .leader-dot { animation: none; }
            .reveal { transition: opacity 150ms ease; }
            .panel-enter { transition: opacity 150ms ease; }
            .panel-from { filter: none; transform: none; }
            .press:active { transform: none; }
        }
    </style>
</head>
<body class="bg-paper text-ink antialiased font-franklin">

    @include('partials.landing.splash')

    @include('partials.landing.nav')
    <main>
        @include('partials.landing.hero')
        @include('partials.landing.workflow')
        @include('partials.landing.features-detail')
        @include('partials.landing.tech')
        @include('partials.landing.final-cta')
    </main>
    @include('partials.landing.footer')

</body>
</html>
