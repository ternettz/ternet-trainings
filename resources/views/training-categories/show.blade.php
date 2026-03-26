@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $category->name }}</h1>
            <p class="text-body-secondary mb-0">{{ $category->description }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('training-categories.edit', $category) }}" class="btn btn-outline-dark">Edit</a>
            <a href="{{ route('trainings.create') }}" class="btn btn-primary">Add training</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Category Details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Slug</dt>
                        <dd class="col-sm-8"><code>{{ $category->slug }}</code></dd>
                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">{{ str_replace('_', ' ', $category->status) }}</dd>
                        <dt class="col-sm-4">Trainings</dt>
                        <dd class="col-sm-8">{{ $category->trainings->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Trainings In This Category</h2>
                        <a href="{{ route('trainings.create') }}" class="btn btn-sm btn-outline-primary">Create training</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($category->trainings as $training)
                                    <tr>
                                        <td>{{ $training->name }}</td>
                                        <td>{{ $training->start_date }} to {{ $training->end_date }}</td>
                                        <td>{{ ucfirst($training->status) }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('trainings.show', $training) }}" class="btn btn-sm btn-outline-primary">Details</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">No trainings found for this category.</td>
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
