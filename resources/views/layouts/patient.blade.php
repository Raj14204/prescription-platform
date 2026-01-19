<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Patient Panel - {{ $title ?? '' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap CSS (optional fallback or enhancement if needed) --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('patient.dashboard') }}">
                Patient Panel
            </a>
<a class="navbar-brand fw-bold" href="{{ route('patient.prescriptions.index') }}">
    My Prescriptions
</a>
<a class="navbar-brand fw-bold" href="{{ route('patient.doctors') }}">
    Doctors
</a>

            <form method="POST" action="{{ route('patient.logout') }}" class="ms-auto">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="container flex-grow-1 py-4">
      @yield('content')
    </main>

    <footer class="bg-success text-white text-center py-3 mt-auto">
        <small>
            &copy; {{ date('Y') }} Prathamesh ❤️
        </small>
    </footer>

    {{-- Bootstrap Bundle JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
