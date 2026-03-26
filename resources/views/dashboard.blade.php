@extends('layouts.admin')

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-2">Dashboard</h1>
                    <p class="text-body-secondary mb-0">
                        Welcome back, {{ auth()->user()->name }}. Use this admin area to manage your account and training records.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5">Profile</h2>
                    <p class="text-body-secondary">Update your display name and keep your account information current.</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">Manage profile</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5">Security</h2>
                    <p class="text-body-secondary">Change your password regularly to keep the admin account secure.</p>
                    <a href="{{ route('profile.edit') }}#password" class="btn btn-outline-dark">Change password</a>
                </div>
            </div>
        </div>
    </div>
@endsection
