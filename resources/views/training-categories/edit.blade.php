@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Edit Training Category</h1>
                    <form method="POST" action="{{ route('training-categories.update', $category) }}">
                        @csrf
                        @method('PUT')
                        @include('training-categories._form')
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update category</button>
                            <a href="{{ route('training-categories.show', $category) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
