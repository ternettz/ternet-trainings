<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Training Management System') }}</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
            crossorigin="anonymous"
        >
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet"
        >
    </head>
    <body class="bg-body-tertiary">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
                    {{ config('app.name', 'Training Management System') }}
                </a>

                @auth
                    <button
                        class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#adminNavbar"
                        aria-controls="adminNavbar"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="adminNavbar">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('training-categories.*') ? 'active' : '' }}" href="{{ route('training-categories.index') }}">
                                    Training Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('trainings.*') ? 'active' : '' }}" href="{{ route('trainings.index') }}">
                                    Trainings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('trainers.*') ? 'active' : '' }}" href="{{ route('trainers.index') }}">
                                    Trainers
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('trainees.*') ? 'active' : '' }}" href="{{ route('trainees.index') }}">
                                    Trainees
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('professions.*') ? 'active' : '' }}" href="{{ route('professions.index') }}">
                                    Professions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('institutions.*') ? 'active' : '' }}" href="{{ route('institutions.index') }}">
                                    Institutions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    Users
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                                    Profile
                                </a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-3">
                            <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success">Profile updated successfully.</div>
                @endif

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success">Password updated successfully.</div>
                @endif

                @if (session('status') === 'category-created')
                    <div class="alert alert-success">Training category created successfully.</div>
                @endif

                @if (session('status') === 'category-updated')
                    <div class="alert alert-success">Training category updated successfully.</div>
                @endif

                @if (session('status') === 'category-deleted')
                    <div class="alert alert-success">Training category deleted successfully.</div>
                @endif

                @if (session('status') === 'training-created')
                    <div class="alert alert-success">Training created successfully.</div>
                @endif

                @if (session('status') === 'training-updated')
                    <div class="alert alert-success">Training updated successfully.</div>
                @endif

                @if (session('status') === 'training-deleted')
                    <div class="alert alert-success">Training deleted successfully.</div>
                @endif

                @if (session('status') === 'profession-created')
                    <div class="alert alert-success">Profession created successfully.</div>
                @endif

                @if (session('status') === 'profession-updated')
                    <div class="alert alert-success">Profession updated successfully.</div>
                @endif

                @if (session('status') === 'profession-deleted')
                    <div class="alert alert-success">Profession deleted successfully.</div>
                @endif

                @if (session('status') === 'institution-created')
                    <div class="alert alert-success">Institution created successfully.</div>
                @endif

                @if (session('status') === 'institution-updated')
                    <div class="alert alert-success">Institution updated successfully.</div>
                @endif

                @if (session('status') === 'institution-deleted')
                    <div class="alert alert-success">Institution deleted successfully.</div>
                @endif

                @if (session('status') === 'user-created')
                    <div class="alert alert-success">User created successfully.</div>
                @endif

                @if (session('status') === 'user-updated')
                    <div class="alert alert-success">User updated successfully.</div>
                @endif

                @if (session('status') === 'user-deleted')
                    <div class="alert alert-success">User deleted successfully.</div>
                @endif

                @if ($errors->has('user'))
                    <div class="alert alert-danger">{{ $errors->first('user') }}</div>
                @endif

                @yield('content')
            </div>
        </main>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
