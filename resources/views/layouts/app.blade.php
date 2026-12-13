@php
    $pageTitle = $attributes->get('title');
    $canvas = $attributes->get('canvas', 'paper');
    $user = auth()->user();
    $nav = [
        ['label' => 'Dashboard', 'icon' => 'desk', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
        ['label' => 'Matters', 'icon' => 'folder', 'route' => 'matters.index', 'active' => request()->routeIs('matters.*', 'documents.*')],
        ['label' => 'Clients', 'icon' => 'people', 'route' => 'clients.index', 'active' => request()->routeIs('clients.*')],
    ];
    $currentMatterId = request()->route('matter')?->id ?? request()->route('document')?->matter_id;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#561c17">
    <title>{{ $pageTitle ? $pageTitle . ' · ' : '' }}CounselOS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/mark-navy.png') }}">

    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace font-franklin text-ink antialiased {{ $canvas === 'desk' ? 'bg-desk' : 'bg-paper' }}"
      x-data="{ nav: false }" @keydown.escape.window="nav = false">

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn btn-primary">Skip to content</a>

    {{-- Mobile bar --}}
    <div class="lg:hidden sticky top-0 z-40 h-14 bg-ox-deep text-white flex items-center justify-between px-3 on-ox">
        <button type="button" class="btn btn-sm text-white hover:bg-white/10 px-2" @click="nav = true"
                aria-controls="sidebar" :aria-expanded="nav.toString()">
            <x-glyph name="menu" />
            <span class="sr-only">Open navigation</span>
        </button>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo/mark-white.png') }}" alt="" class="h-6 w-6 object-contain">
            <span class="font-semibold text-lg tracking-[-0.01em]">CounselOS</span>
        </a>
        <a href="{{ route('matters.create') }}" class="btn btn-sm text-white hover:bg-white/10 px-2">
            <x-glyph name="plus" />
            <span class="sr-only">New matter</span>
        </a>
    </div>

    {{-- Drawer scrim (mobile) --}}
    <div x-show="nav" x-cloak class="lg:hidden fixed inset-0 z-40 bg-ink/50"
         x-transition:enter="transition-opacity duration-200" x-transition:enter-start="opacity-0"
         x-transition:leave="transition-opacity duration-150" x-transition:leave-end="opacity-0"
         @click="nav = false"></div>

    {{-- Sidebar: the binder's spine --}}
    <aside id="sidebar"
           class="drawer on-ox fixed inset-y-0 left-0 z-50 w-72 lg:w-60 flex flex-col bg-ox-deep text-white -translate-x-full lg:translate-x-0"
           :class="nav ? '!translate-x-0' : ''" aria-label="Workspace">
        <div class="h-16 flex items-center justify-between px-5 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo/mark-white.png') }}" alt="" class="h-7 w-7 object-contain">
                <span class="font-semibold text-lg tracking-[-0.01em]">CounselOS</span>
            </a>
            <button type="button" class="lg:hidden btn btn-sm text-white hover:bg-white/10 px-2" @click="nav = false">
                <x-glyph name="x" />
                <span class="sr-only">Close navigation</span>
            </button>
        </div>

        <div class="px-4 space-y-3">
            <form method="GET" action="{{ route('search') }}" role="search" class="relative">
                <x-glyph name="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-white/70" />
                <label for="app-search" class="sr-only">Search matters, clients and documents</label>
                <input id="app-search" name="q" type="search" value="{{ request()->routeIs('search') ? request('q') : '' }}"
                       placeholder="Search everything"
                       class="w-full h-10 rounded-none border border-white/15 bg-white/[0.08] pl-9 pr-3 text-sm text-white placeholder:text-white/60
                              focus:border-white/60 focus:bg-white/[0.12] focus:ring-0 focus:outline-none">
            </form>
            <a href="{{ route('matters.create') }}" class="btn btn-inverse w-full">
                <x-glyph name="plus" class="w-4 h-4" /> New matter
            </a>
        </div>

        <nav class="mt-6 px-2" aria-label="Main">
            <ul class="space-y-0.5">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 h-10 px-3 text-[15px] transition-colors duration-150
                                  {{ $item['active'] ? 'bg-white/[0.12] text-white font-semibold' : 'text-white/80 hover:bg-white/[0.06] hover:text-white' }}">
                            <x-glyph :name="$item['icon']" class="w-[18px] h-[18px]" />
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @if (! empty($sidebarMatters) && $sidebarMatters->isNotEmpty())
            <div class="mt-8 px-2 min-h-0 overflow-y-auto">
                <p class="px-3 mb-2 text-[13px] font-semibold text-white/70">Active matters</p>
                <ul class="space-y-0.5">
                    @foreach ($sidebarMatters as $m)
                        <li>
                            <a href="{{ route('matters.show', $m) }}" @if ($currentMatterId === $m->id) aria-current="page" @endif
                               class="block px-3 py-1.5 text-sm leading-snug transition-colors duration-150
                                      {{ $currentMatterId === $m->id ? 'bg-white/[0.12] text-white' : 'text-white/75 hover:bg-white/[0.06] hover:text-white' }}">
                                <span class="block truncate">{{ $m->title }}</span>
                                <span class="block truncate text-[12px] text-white/60">{{ $m->client?->name }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-auto border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 bg-white/15 flex items-center justify-center text-sm font-semibold shrink-0" aria-hidden="true">
                    {{ strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                    <p class="text-[12px] text-white/65 truncate">{{ $user->email }}</p>
                </div>
            </div>
            <div class="mt-3 flex gap-1">
                <a href="{{ route('profile.edit') }}"
                   class="btn btn-sm flex-1 text-white/85 hover:text-white hover:bg-white/10 {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white' : '' }}">
                    <x-glyph name="user" class="w-4 h-4" /> Profile
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="btn btn-sm w-full text-white/85 hover:text-white hover:bg-white/10">
                        <x-glyph name="logout" class="w-4 h-4" /> Sign out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-60 min-h-screen">
        <main id="main" tabindex="-1" class="outline-none">
            @if (session('status') || session('error'))
                <div class="px-5 sm:px-8 lg:px-10 pt-6 max-w-[1320px]">
                    @if (session('status'))
                        <div role="status" class="flex items-start gap-2.5 border border-rule bg-white px-4 py-3 text-sm">
                            <x-glyph name="check" class="w-4 h-4 mt-0.5 text-tab-task" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div role="alert" class="flex items-start gap-2.5 border border-[#a4161a]/40 bg-[#fdf2f2] px-4 py-3 text-sm text-[#7a1013]">
                            <x-glyph name="alert" class="w-4 h-4 mt-0.5" />
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
