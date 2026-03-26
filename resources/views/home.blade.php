@extends('layouts.public')

@section('content')
    <section class="py-5 bg-primary bg-gradient text-white">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge text-bg-light text-primary mb-3">Training Management Portal</span>
                    <h1 class="display-5 fw-bold mb-3">Find active trainings, track categories, and register the right people faster.</h1>
                    <p class="lead mb-4">
                        Browse current training opportunities, explore categories, and review programme dates from one central public catalogue.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="bg-white bg-opacity-10 rounded-3 px-4 py-3">
                            <div class="fs-3 fw-bold">{{ $trainings->total() }}</div>
                            <div class="small text-white-50">Active trainings shown</div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 px-4 py-3">
                            <div class="fs-3 fw-bold">{{ $categories->count() }}</div>
                            <div class="small text-white-50">Active categories</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4 text-dark">
                            <h2 class="h4 mb-3">What this website offers</h2>
                            <ul class="mb-0 ps-3">
                                <li class="mb-2">Public access to active training programmes.</li>
                                <li class="mb-2">Category-based browsing for quicker discovery.</li>
                                <li class="mb-2">Clear schedules, descriptions, and current statuses.</li>
                                <li class="mb-0">Administrative tools for managing records securely.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8 order-2 order-lg-1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="h3 mb-1">
                                @if ($selectedCategory)
                                    {{ $selectedCategory->name }} Trainings
                                @else
                                    Active Trainings
                                @endif
                            </h2>
                            <p class="text-body-secondary mb-0">
                                @if ($selectedCategory)
                                    Showing active trainings under the selected category.
                                @else
                                    Browse all currently active trainings available in the system.
                                @endif
                            </p>
                        </div>

                        @if ($selectedCategory)
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Clear filter</a>
                        @endif
                    </div>

                    <div class="row g-4">
                        @forelse ($trainings as $training)
                            <div class="col-md-6">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                            <span class="badge text-bg-success">Active</span>
                                            <span class="badge text-bg-light">{{ $training->category?->name }}</span>
                                        </div>
                                        <h3 class="h5">{{ $training->name }}</h3>
                                        <p class="text-body-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($training->description, 140) }}</p>
                                        <div class="small text-body-secondary">
                                            <div><strong>Start:</strong> {{ $training->start_date }}</div>
                                            <div><strong>End:</strong> {{ $training->end_date }}</div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ route('public-trainings.show', $training) }}" class="btn btn-outline-primary btn-sm">View details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info mb-0">No active trainings found for this category.</div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">
                        {{ $trainings->links() }}
                    </div>
                </div>

                <div class="col-lg-4 order-1 order-lg-2">
                    <div class="card border-0 shadow-sm sticky-lg-top" style="top: 1.5rem;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="h5 mb-0">Training Categories</h2>
                                <span class="badge text-bg-dark">{{ $categories->count() }}</span>
                            </div>

                            <div class="list-group list-group-flush">
                                <a
                                    href="{{ route('home') }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $selectedCategory ? '' : 'active' }}"
                                >
                                    <span>All Categories</span>
                                    <span class="badge {{ $selectedCategory ? 'text-bg-light' : 'text-bg-primary' }}">
                                        {{ $categories->sum('active_trainings_count') }}
                                    </span>
                                </a>

                                @foreach ($categories as $category)
                                    <a
                                        href="{{ route('home', ['category' => $category->slug]) }}"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ optional($selectedCategory)->is($category) ? 'active' : '' }}"
                                    >
                                        <span>{{ $category->name }}</span>
                                        <span class="badge {{ optional($selectedCategory)->is($category) ? 'text-bg-primary' : 'text-bg-light' }}">
                                            {{ $category->active_trainings_count }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
