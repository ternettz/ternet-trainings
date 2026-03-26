@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Edit Institution</h1>
                    <form method="POST" action="{{ route('institutions.update', $institution) }}">
                        @csrf
                        @method('PUT')
                        @include('institutions._form')
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update institution</button>
                            <a href="{{ route('institutions.show', $institution) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
