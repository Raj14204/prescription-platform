<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Panel - @yield('title')</title>

    {{-- Vite CSS/JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap CDN fallback (optional) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    {{-- Navbar --}}
   <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('doctor.dashboard') }}">
            Doctor Panel
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#doctorNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="doctorNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"
                       href="{{ route('doctor.dashboard') }}">
                       Dashboard
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('doctor.profile') ? 'active' : '' }}"
                       href="{{ route('doctor.profile') }}">
                       Profile
                    </a>
                </li> --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('doctor.consultations') ? 'active' : '' }}"
                       href="{{ route('doctor.consultations') }}">
                       Consultations
                    </a>
                </li>

            </ul>

            <form method="POST" action="{{ route('doctor.logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>

        </div>

    </div>
</nav>


    <div class="container-fluid mt-4">
        <div class="row">

            {{-- Sidebar --}}
          <div class="col-md-3 col-lg-2 mb-4">
    <div class="card shadow-sm p-3 text-center d-flex flex-column align-items-center">
        <img src="{{ auth()->guard('doctor')->user()->profile_image 
                    ? asset('storage/' . auth()->guard('doctor')->user()->profile_image)
                    : asset('images/default-avatar.jpg') }}" 
             alt="Profile Image" class="rounded-circle mb-3" width="100" height="100">
        <h5>{{ auth()->guard('doctor')->user()->name }}</h5>
        <p class="text-muted mb-0">{{ auth()->guard('doctor')->user()->specialty }}</p>
        <small class="text-muted">{{ auth()->guard('doctor')->user()->experience }} years experience</small>
    </div>
</div>


            {{-- Main Content --}}
            <div class="col-md-9 col-lg-10">
                @yield('content')
            </div>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
