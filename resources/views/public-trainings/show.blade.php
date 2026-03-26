@extends('layouts.public')

@section('content')
    <section class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <a href="{{ route('home', ['category' => $training->category?->slug]) }}" class="text-decoration-none small fw-semibold">
                        {{ $training->category?->name }}
                    </a>
                    <h1 class="display-6 fw-bold mt-2 mb-3">{{ $training->name }}</h1>
                    <p class="lead text-body-secondary">{{ $training->description }}</p>

                    <div class="row row-cols-1 row-cols-md-3 g-3 mt-2">
                        <div class="col">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="text-body-secondary small">Start date</div>
                                    <div class="fw-semibold">{{ $training->start_date }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="text-body-secondary small">End date</div>
                                    <div class="fw-semibold">{{ $training->end_date }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <div class="text-body-secondary small">Registered trainees</div>
                                    <div class="fw-semibold">{{ $training->trainees->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="h4 mb-3">Register For This Training</h2>

                            @if (session('status') === 'registration-submitted')
                                <div class="alert alert-success">Your registration has been submitted successfully.</div>
                            @endif

                            <form method="POST" action="{{ route('public-trainings.register', $training) }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">Phone number</label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="profession_id" class="form-label">Profession</label>
                                    <select class="form-select @error('profession_id') is-invalid @enderror" id="profession_id" name="profession_id" required>
                                        <option value="">Select profession</option>
                                        @foreach ($professions as $profession)
                                            <option value="{{ $profession->id }}" @selected((string) old('profession_id') === (string) $profession->id)>
                                                {{ $profession->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('profession_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="institution_id" class="form-label">Institution</label>
                                    <select class="form-select @error('institution_id') is-invalid @enderror" id="institution_id" name="institution_id" required>
                                        <option value="">Select institution</option>
                                        @foreach ($institutions as $institution)
                                            <option value="{{ $institution->id }}" @selected((string) old('institution_id') === (string) $institution->id)>
                                                {{ $institution->name }}
                                            </option>
                                        @endforeach
                                        <option value="other" @selected(old('institution_id') === 'other')>Other</option>
                                    </select>
                                    @error('institution_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3 {{ old('institution_id') === 'other' ? '' : 'd-none' }}" id="institution_name_wrapper">
                                    <label for="institution_name" class="form-label">Institution name</label>
                                    <input type="text" class="form-control @error('institution_name') is-invalid @enderror" id="institution_name" name="institution_name" value="{{ old('institution_name') }}">
                                    @error('institution_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Register now</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const institutionSelect = document.getElementById('institution_id');
            const institutionNameWrapper = document.getElementById('institution_name_wrapper');
            const institutionNameInput = document.getElementById('institution_name');

            if (! institutionSelect || ! institutionNameWrapper || ! institutionNameInput) {
                return;
            }

            const toggleInstitutionName = () => {
                const isOther = institutionSelect.value === 'other';
                institutionNameWrapper.classList.toggle('d-none', ! isOther);
                institutionNameInput.required = isOther;

                if (! isOther) {
                    institutionNameInput.value = '';
                }
            };

            institutionSelect.addEventListener('change', toggleInstitutionName);
            toggleInstitutionName();
        });
    </script>
@endsection
