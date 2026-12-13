@php($demo = \App\Models\User::where('email', 'demo@counselos.test')->exists())

<x-guest-layout title="Sign in">
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Sign in</h1>
    <p class="mt-2 text-[15px] text-muted">Open your matters where you left them.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5" x-data="busyForm" @submit="submit($event)" x-ref="form">
        @csrf

        <x-auth-session-status :status="session('status')" />

        @if ($demo)
            <div class="border border-rule bg-white px-4 py-3.5 flex items-center justify-between gap-4">
                <div class="min-w-0 text-sm">
                    <p class="font-semibold">Exploring CounselOS?</p>
                    <p class="text-muted mt-0.5">The demo account opens a seeded lease review.</p>
                </div>
                <button type="button" class="btn btn-secondary btn-sm shrink-0"
                        @click="$refs.email.value = 'demo@counselos.test'; $refs.password.value = 'password'; $refs.submit.focus()">
                    Use demo
                </button>
            </div>
        @endif

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                          x-ref="email" :aria-invalid="$errors->has('email') ? 'true' : null" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-baseline justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-[13px] link" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                          x-ref="password" :aria-invalid="$errors->has('password') ? 'true' : null" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2.5 text-sm text-ink cursor-pointer select-none">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded-none border-rule text-ox focus:ring-ox">
            Keep me signed in
        </label>

        <button type="submit" x-ref="submit" class="btn btn-primary w-full h-11" :disabled="busy">
            <span x-show="!busy">Sign in</span>
            <span x-show="busy" x-cloak>Signing in…</span>
        </button>

        @if (Route::has('register'))
            <p class="text-sm text-muted text-center">New here? <a href="{{ route('register') }}" class="link">Create an account</a></p>
        @endif
    </form>

    <p class="lg:hidden mt-10 pt-5 border-t border-rule text-[13px] text-muted">
        AI findings are review assistance for a qualified legal professional, not legal advice.
    </p>
</x-guest-layout>
