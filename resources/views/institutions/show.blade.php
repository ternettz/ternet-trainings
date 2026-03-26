@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $institution->name }}</h1>
            <p class="text-body-secondary mb-0">View trainees linked to this institution.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-outline-dark">Edit institution</a>
            <a href="{{ route('institutions.index') }}" class="btn btn-outline-secondary">Back to institutions</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Registered Trainees</h2>
                <span class="badge text-bg-primary">{{ $institution->trainees->count() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Profession</th>
                            <th>Trainings</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($institution->trainees as $trainee)
                            <tr>
                                <td>{{ $trainee->name }}</td>
                                <td>{{ $trainee->email }}</td>
                                <td>{{ $trainee->phone_number }}</td>
                                <td>{{ $trainee->profession?->name }}</td>
                                <td>{{ $trainee->trainings->count() }}</td>
                                <td class="text-end">
                                    <x-admin.icon-link :href="route('trainees.show', $trainee)" icon="eye" label="View trainee" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-body-secondary">No trainees are linked to this institution.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
