@php $matter = $matter ?? null; @endphp
<div class="space-y-5">
    @unless ($matter)
        <div>
            <label for="client_id" class="field-label">Client</label>
            <select id="client_id" name="client_id" required class="field h-11" @error('client_id') aria-invalid="true" @enderror>
                <option value="">Choose a client</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) old('client_id', $preselectedClientId) === (string) $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
            @error('client_id') <p class="field-error">{{ $message }}</p> @enderror
            <p class="field-hint">Not listed? <a href="{{ route('clients.create') }}" class="link">Add a client</a> first.</p>
        </div>
    @endunless

    <div>
        <label for="title" class="field-label">Title</label>
        <input id="title" type="text" name="title" required maxlength="160" class="field h-11"
               value="{{ old('title', $matter?->title) }}" placeholder="Lease Review - Riverside Office Unit" @error('title') aria-invalid="true" @enderror>
        @error('title') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="practice_area" class="field-label">Practice area <span class="font-normal text-muted">(optional)</span></label>
            <input id="practice_area" type="text" name="practice_area" maxlength="120" class="field h-11"
                   value="{{ old('practice_area', $matter?->practice_area) }}" placeholder="Commercial Real Estate">
            @error('practice_area') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="field-label">Status</label>
            <select id="status" name="status" required class="field h-11">
                @foreach (['open' => 'Open', 'in_review' => 'In review', 'waiting_client' => 'Waiting client', 'closed' => 'Closed'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $matter?->status ?? 'open') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label for="description" class="field-label">Description <span class="font-normal text-muted">(optional)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="2000" class="field">{{ old('description', $matter?->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>
