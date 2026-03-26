@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Create Training</h1>
                    <form method="POST" action="{{ route('trainings.store') }}">
                        @csrf
                        @include('trainings._form')
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save training</button>
                            <a href="{{ route('trainings.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
