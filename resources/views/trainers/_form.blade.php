<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $trainer->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $trainer->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="profession_id" class="form-label">Profession</label>
    <select class="form-select @error('profession_id') is-invalid @enderror" id="profession_id" name="profession_id" required>
        <option value="">Select profession</option>
        @foreach ($professions as $profession)
            <option value="{{ $profession->id }}" @selected((string) old('profession_id', $trainer->profession_id ?? '') === (string) $profession->id)>
                {{ $profession->name }}
            </option>
        @endforeach
    </select>
    @error('profession_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
