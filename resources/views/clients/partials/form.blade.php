@php $client = $client ?? null; @endphp
<div class="space-y-5">
    <div>
        <label for="name" class="field-label">Name</label>
        <input id="name" type="text" name="name" required class="field h-11" value="{{ old('name', $client?->name) }}" @error('name') aria-invalid="true" @enderror>
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="organization" class="field-label">Organization <span class="font-normal text-muted">(optional)</span></label>
        <input id="organization" type="text" name="organization" class="field h-11" value="{{ old('organization', $client?->organization) }}">
        @error('organization') <p class="field-error">{{ $message }}</p> @enderror
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="email" class="field-label">Email <span class="font-normal text-muted">(optional)</span></label>
            <input id="email" type="email" name="email" class="field h-11" value="{{ old('email', $client?->email) }}" @error('email') aria-invalid="true" @enderror>
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="field-label">Phone <span class="font-normal text-muted">(optional)</span></label>
            <input id="phone" type="tel" name="phone" class="field h-11" value="{{ old('phone', $client?->phone) }}">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label for="address" class="field-label">Address <span class="font-normal text-muted">(optional)</span></label>
        <textarea id="address" name="address" rows="2" class="field">{{ old('address', $client?->address) }}</textarea>
    </div>
    <div>
        <label for="notes" class="field-label">Notes <span class="font-normal text-muted">(optional)</span></label>
        <textarea id="notes" name="notes" rows="3" class="field">{{ old('notes', $client?->notes) }}</textarea>
    </div>
</div>
