@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Edit Profession</h1>
                    <form method="POST" action="{{ route('professions.update', $profession) }}">
                        @csrf
                        @method('PUT')
                        @include('professions._form')
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update profession</button>
                            <a href="{{ route('professions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
