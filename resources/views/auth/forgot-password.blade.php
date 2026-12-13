<x-guest-layout title="Reset password">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink mb-6">
        <x-glyph name="arrow-left" class="w-4 h-4" /> Back to sign in
    </a>
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Reset your password</h1>
    <p class="mt-2 text-[15px] text-muted">Enter your account email and we'll send a link to choose a new password.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5" x-data="busyForm" @submit="submit($event)">
        @csrf
        <x-auth-session-status :status="session('status')" />
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                          :aria-invalid="$errors->has('email') ? 'true' : null" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <button type="submit" class="btn btn-primary w-full h-11" :disabled="busy">Email reset link</button>
    </form>
</x-guest-layout>
