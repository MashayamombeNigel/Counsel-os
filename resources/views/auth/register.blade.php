<x-guest-layout title="Create an account">
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Create an account</h1>
    <p class="mt-2 text-[15px] text-muted">Start a workspace for your matters.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5" x-data="busyForm" @submit="submit($event)">
        @csrf
        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                          :aria-invalid="$errors->has('name') ? 'true' : null" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                          :aria-invalid="$errors->has('email') ? 'true' : null" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                          :aria-invalid="$errors->has('password') ? 'true' : null" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Confirm password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
        <button type="submit" class="btn btn-primary w-full h-11" :disabled="busy">Create account</button>
        <p class="text-sm text-muted text-center">Already have an account? <a href="{{ route('login') }}" class="link">Sign in</a></p>
    </form>
</x-guest-layout>
