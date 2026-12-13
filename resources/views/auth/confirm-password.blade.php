<x-guest-layout title="Confirm password">
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Confirm your password</h1>
    <p class="mt-2 text-[15px] text-muted">This area is protected. Enter your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5" x-data="busyForm" @submit="submit($event)">
        @csrf
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" autofocus
                          :aria-invalid="$errors->has('password') ? 'true' : null" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <button type="submit" class="btn btn-primary w-full h-11" :disabled="busy">Confirm</button>
    </form>
</x-guest-layout>
