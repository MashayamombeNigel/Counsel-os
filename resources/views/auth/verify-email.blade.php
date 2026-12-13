<x-guest-layout title="Verify your email">
    <h1 class="text-[1.75rem] leading-tight font-semibold tracking-[-0.025em]">Check your inbox</h1>
    <p class="mt-2 text-[15px] text-muted">We sent a verification link to your email address. Open it to finish setting up your account.</p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mt-6" status="A new verification link is on its way." />
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Resend link</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-quiet">Sign out</button>
        </form>
    </div>
</x-guest-layout>
