@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $profession->name }}</h1>
            <p class="text-body-secondary mb-0">View the trainers and trainees linked to this profession.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('professions.edit', $profession) }}" class="btn btn-outline-dark">Edit profession</a>
            <a href="{{ route('professions.index') }}" class="btn btn-outline-secondary">Back to professions</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-body-secondary small">Status</div>
                    <div class="h5 mb-0 text-capitalize">{{ str_replace('_', ' ', $profession->status) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-body-secondary small">Trainers</div>
                    <div class="h5 mb-0">{{ $profession->trainers->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-body-secondary small">Trainees</div>
                    <div class="h5 mb-0">{{ $profession->trainees->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Trainers</h2>
                        <span class="badge text-bg-primary">{{ $profession->trainers->count() }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Trainings</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($profession->trainers as $trainer)
                                    <tr>
                                        <td>{{ $trainer->name }}</td>
                                        <td>{{ $trainer->email }}</td>
                                        <td>{{ $trainer->trainings_count }}</td>
                                        <td class="text-end">
                                            <x-admin.icon-link :href="route('trainers.show', $trainer)" icon="eye" label="View trainer" />
                                            <x-admin.icon-link :href="route('trainers.edit', $trainer)" icon="pencil" label="Edit trainer" variant="outline-dark" />
                                            <x-admin.icon-delete :action="route('trainers.destroy', $trainer)" label="Delete trainer" confirm="Delete this trainer?" />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">No trainers are linked to this profession.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Trainees</h2>
                        <span class="badge text-bg-primary">{{ $profession->trainees->count() }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Trainings</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($profession->trainees as $trainee)
                                    <tr>
                                        <td>
                                            <a href="{{ route('trainees.show', $trainee) }}" class="text-decoration-none">
                                                {{ $trainee->name }}
                                            </a>
                                        </td>
                                        <td>{{ $trainee->email }}</td>
                                        <td>{{ $trainee->phone_number }}</td>
                                        <td>{{ $trainee->trainings_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">No trainees are linked to this profession.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
