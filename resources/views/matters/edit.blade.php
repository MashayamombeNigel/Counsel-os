<x-app-layout :title="'Edit ' . $matter->title">
    <div class="px-5 sm:px-8 lg:px-10 py-8 max-w-[1320px]">
        <x-page-header title="Edit matter" :back="route('matters.show', $matter)" :back-label="$matter->title" />
        <form method="POST" action="{{ route('matters.update', $matter) }}" class="max-w-2xl" x-data="busyForm" @submit="submit($event)">
            @csrf
            @method('PUT')
            @include('matters.partials.form', ['matter' => $matter])
            <div class="mt-8 pt-5 border-t border-rule flex justify-end gap-2">
                <a href="{{ route('matters.show', $matter) }}" class="btn btn-quiet">Cancel</a>
                <button class="btn btn-primary" :disabled="busy">Save changes</button>
            </div>
        </form>
    </div>
</x-app-layout>
