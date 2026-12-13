@php($pageTitle = $attributes->get('title'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6e2620">
    <title>{{ $pageTitle ? $pageTitle . ' · ' : '' }}CounselOS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/mark-navy.png') }}">

    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace font-franklin text-ink antialiased bg-paper">
    <div class="min-h-screen lg:grid lg:grid-cols-12">
        {{-- The binder's closed cover --}}
        <aside class="on-ox relative bg-ox text-white lg:col-span-5 px-6 py-6 sm:px-10 lg:px-12 lg:py-12 flex flex-col">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 self-start">
                <img src="{{ asset('images/logo/mark-white.png') }}" alt="" class="h-8 w-8 object-contain">
                <span class="font-semibold text-xl tracking-[-0.015em]">CounselOS</span>
            </a>

            <div class="hidden lg:block mt-auto">
                <p class="text-[2.6rem] leading-[1.04] font-semibold tracking-[-0.035em] max-w-[12ch] text-balance">
                    Every clause read. Every deadline tabbed.
                </p>
                <p class="mt-5 text-lg text-white/80 max-w-[38ch]">
                    Matter intelligence for small legal teams: risks, obligations and deadlines, each tied to the clause it came from.
                </p>
            </div>

            <p class="hidden lg:block mt-12 pt-5 border-t border-white/20 text-[13px] text-white/75 max-w-[52ch]">
                AI findings are review assistance for a qualified legal professional, not legal advice.
            </p>

            {{-- The four exhibit tabs on the cover's fore-edge --}}
            <div class="hidden lg:flex absolute right-0 top-1/2 -translate-y-1/2 flex-col gap-1.5" aria-hidden="true">
                <span class="w-2 h-14 bg-tab-risk"></span>
                <span class="w-2 h-14 bg-tab-deadline"></span>
                <span class="w-2 h-14 bg-tab-task"></span>
                <span class="w-2 h-14 bg-tab-research"></span>
            </div>
        </aside>

        <main class="lg:col-span-7 flex items-start lg:items-center justify-center px-6 py-10 sm:px-10 lg:py-16">
            <div class="w-full max-w-[26rem]">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
