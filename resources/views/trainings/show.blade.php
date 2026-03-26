@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $training->name }}</h1>
            <p class="text-body-secondary mb-0">{{ $training->description }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainings.export.excel', $training) }}" class="btn btn-outline-success">Export Excel</a>
            <a href="{{ route('trainings.export.pdf', $training) }}" class="btn btn-outline-danger">Export PDF</a>
            <a href="{{ route('trainings.edit', $training) }}" class="btn btn-outline-dark">Edit</a>
            <a href="{{ route('trainings.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Training Details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Category</dt>
                        <dd class="col-sm-8">
                            <a href="{{ route('training-categories.show', $training->category) }}">{{ $training->category?->name }}</a>
                        </dd>
                        <dt class="col-sm-4">Start date</dt>
                        <dd class="col-sm-8">{{ $training->start_date }}</dd>
                        <dt class="col-sm-4">End date</dt>
                        <dd class="col-sm-8">{{ $training->end_date }}</dd>
                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">{{ ucfirst($training->status) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Registered Trainees</h2>
                        <span class="badge text-bg-primary">{{ $training->trainees->count() }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Profession</th>
                                    <th>Institution</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($training->trainees as $trainee)
                                    <tr>
                                        <td>{{ $trainee->name }}</td>
                                        <td>{{ $trainee->email }}</td>
                                        <td>{{ $trainee->phone_number }}</td>
                                        <td>{{ $trainee->profession?->name }}</td>
                                        <td>{{ $trainee->institution?->name ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-body-secondary">No trainees registered for this training.</td>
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
