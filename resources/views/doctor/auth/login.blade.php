@extends('layouts.app')

@section('title', 'Doctor Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold text-primary">Doctor Login</h4>

                {{-- Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('doctor.login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control rounded-3" placeholder="Email Address" value="{{ old('email') }}" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required>
                    </div>

                    <button class="btn btn-primary w-100 rounded-3 fw-bold">Login</button>

                    <div class="text-center mt-3">
                        <small>Don't have an account? <a href="{{ route('doctor.register') }}" class="text-primary">Register here</a></small>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
