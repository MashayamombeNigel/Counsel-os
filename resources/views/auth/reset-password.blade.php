<x-guest-layout title="Choose a new password">
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Choose a new password</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5" x-data="busyForm" @submit="submit($event)">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username"
                          :aria-invalid="$errors->has('email') ? 'true' : null" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" value="New password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                          :aria-invalid="$errors->has('password') ? 'true' : null" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Confirm new password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
        <button type="submit" class="btn btn-primary w-full h-11" :disabled="busy">Save password</button>
    </form>
</x-guest-layout>
