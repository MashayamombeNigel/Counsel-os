<x-app-layout title="New matter">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="New matter" :back="route('matters.index')" back-label="Matters" />
        <form method="POST" action="{{ route('matters.store') }}" class="max-w-2xl" x-data="busyForm" @submit="submit($event)">
            @csrf
            @include('matters.partials.form')
            <div class="mt-8 pt-5 border-t border-rule flex justify-end gap-2">
                <a href="{{ url()->previous() === url()->current() ? route('matters.index') : url()->previous() }}" class="btn btn-quiet">Cancel</a>
                <button class="btn btn-primary" :disabled="busy">Create matter</button>
            </div>
        </form>
    </div>
</x-app-layout>
