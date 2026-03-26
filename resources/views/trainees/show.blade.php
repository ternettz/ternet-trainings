@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $trainee->name }}</h1>
            <p class="text-body-secondary mb-0">View trainee details and the list of trainings attended.</p>
        </div>
        <a href="{{ route('trainees.index') }}" class="btn btn-outline-secondary">Back to trainees</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Trainee Details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $trainee->email }}</dd>
                        <dt class="col-sm-4">Phone</dt>
                        <dd class="col-sm-8">{{ $trainee->phone_number }}</dd>
                        <dt class="col-sm-4">Profession</dt>
                        <dd class="col-sm-8">{{ $trainee->profession?->name }}</dd>
                        <dt class="col-sm-4">Institution</dt>
                        <dd class="col-sm-8">{{ $trainee->institution?->name ?? 'N/A' }}</dd>
                        <dt class="col-sm-4">Trainings</dt>
                        <dd class="col-sm-8">{{ $trainee->trainings->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Trainings Attended</h2>
                        <span class="badge text-bg-primary">{{ $trainee->trainings->count() }}</span>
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
                                @forelse ($trainee->trainings as $training)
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
                                        <td colspan="4" class="text-center py-4 text-body-secondary">This trainee has not been registered for any trainings yet.</td>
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
