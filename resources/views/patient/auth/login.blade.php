@extends('layouts.app')

@section('title', 'Patient Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <h3 class="mb-4 text-center">Patient Login</h3>

        <x-alert />

        <form method="POST" action="{{ route('patient.login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
            <div class="text-center mt-3">
                        <small>Don't have an account? <a href="{{ route('patient.register') }}" class="text-primary">Register here</a></small>
                    </div>
        </form>
    </div>
</div>
@endsection
