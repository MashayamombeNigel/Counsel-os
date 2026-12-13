<x-app-layout title="Profile">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Profile" />
        <div class="max-w-2xl space-y-14">
            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
