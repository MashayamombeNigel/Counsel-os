<header class="sticky top-0 z-50 bg-ox-deep text-white" x-data="{ open: false }" @keydown.escape.window="open = false">
    <nav class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 h-16 flex items-center justify-between gap-6" aria-label="Primary">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0 rounded-sm">
            <img src="{{ asset('images/logo/mark-white.png') }}" alt="" class="h-7 w-7 object-contain" width="28" height="28">
            <span class="font-semibold text-lg tracking-[-0.01em]">CounselOS</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm text-white/75">
            <a href="#how-it-works" class="hover:text-white transition-colors">How it works</a>
            <a href="#findings" class="hover:text-white transition-colors">What it finds</a>
            <a href="#built" class="hover:text-white transition-colors">How it's built</a>
        </div>

        <div class="hidden md:flex items-center gap-2">
            @auth
                <a href="{{ url('/dashboard') }}" class="press inline-flex items-center h-10 px-4 bg-white text-ox-deep text-sm font-semibold hover:bg-paper">Go to dashboard</a>
            @else
                <a href="{{ route('login') }}" class="press inline-flex items-center h-10 px-3 text-sm font-medium text-white/80 hover:text-white">Sign in</a>
                <a href="{{ route('login') }}" class="press inline-flex items-center h-10 px-4 bg-white text-ox-deep text-sm font-semibold hover:bg-paper">Open the demo</a>
            @endauth
        </div>

        <button type="button" @click="open = !open" class="md:hidden press -mr-2 w-11 h-11 inline-flex items-center justify-center" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Menu">
            <svg x-show="!open" width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 7h16M3 15h16"/></svg>
            <svg x-show="open" x-cloak width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M5 5l12 12M17 5L5 17"/></svg>
        </button>
    </nav>

    <div id="mobile-menu" x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-out duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="md:hidden border-t border-white/10 px-5 pb-5">
        <a @click="open = false" href="#how-it-works" class="block py-3.5 border-b border-white/10 text-base">How it works</a>
        <a @click="open = false" href="#findings" class="block py-3.5 border-b border-white/10 text-base">What it finds</a>
        <a @click="open = false" href="#built" class="block py-3.5 border-b border-white/10 text-base">How it's built</a>
        <div class="grid grid-cols-2 gap-3 pt-5">
            @auth
                <a href="{{ url('/dashboard') }}" class="col-span-2 press h-12 inline-flex items-center justify-center bg-white text-ox-deep font-semibold">Go to dashboard</a>
            @else
                <a href="{{ route('login') }}" class="press h-12 inline-flex items-center justify-center border border-white/30 font-medium">Sign in</a>
                <a href="{{ route('login') }}" class="press h-12 inline-flex items-center justify-center bg-white text-ox-deep font-semibold">Open the demo</a>
            @endauth
        </div>
    </div>
</header>
