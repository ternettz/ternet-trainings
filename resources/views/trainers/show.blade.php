@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $trainer->name }}</h1>
            <p class="text-body-secondary mb-0">View trainer details and the list of trainings conducted.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-outline-dark">Edit trainer</a>
            <x-admin.icon-delete :action="route('trainers.destroy', $trainer)" label="Delete trainer" confirm="Delete this trainer?" />
            <a href="{{ route('trainers.index') }}" class="btn btn-outline-secondary">Back to trainers</a>
        </div>
    </div>

    @if (session('status') === 'trainer-updated')
        <div class="alert alert-success">Trainer details updated successfully.</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Trainer Details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $trainer->email }}</dd>
                        <dt class="col-sm-4">Profession</dt>
                        <dd class="col-sm-8">{{ $trainer->professionModel?->name }}</dd>
                        <dt class="col-sm-4">Trainings</dt>
                        <dd class="col-sm-8">{{ $trainer->trainings->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Trainings Conducted</h2>
                        <span class="badge text-bg-primary">{{ $trainer->trainings->count() }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Training</th>
                                    <th>Category</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($trainer->trainings as $training)
                                    <tr>
                                        <td>
                                            <a href="{{ route('trainings.show', $training) }}" class="text-decoration-none">
                                                {{ $training->name }}
                                            </a>
                                        </td>
                                        <td>{{ $training->category?->name }}</td>
                                        <td>{{ $training->start_date }} to {{ $training->end_date }}</td>
                                        <td>{{ ucfirst($training->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">This trainer has not conducted any trainings yet.</td>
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
