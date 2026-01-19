@extends('layouts.app')

@section('title', 'Doctor Registration')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold text-primary">Doctor Registration</h4>

                {{-- Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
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

                <form action="{{ route('doctor.register') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Profile Image --}}
                    <div class="mb-3 text-center">
                        <img id="preview-image" src="{{ asset('images/default-avatar.jpg') }}" 
                             class="rounded-circle mb-2" width="100" height="100" alt="Profile Preview">
                        <input type="file" name="profile_image" class="form-control" onchange="previewImage(event)">
                    </div>

                    {{-- Name --}}
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Full Name" value="{{ old('name') }}" required>
                    </div>

                    {{-- Specialty --}}
                    <div class="mb-3">
                        <input type="text" name="specialty" class="form-control rounded-3" placeholder="Specialty" value="{{ old('specialty') }}" required>
                    </div>

                    {{-- Experience --}}
                    <div class="mb-3">
                        <input type="number" step="0.1" name="experience" class="form-control rounded-3" placeholder="Experience (Years)" value="{{ old('experience') }}" required>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control rounded-3" placeholder="Email" value="{{ old('email') }}" required>
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <input type="text" name="phone" class="form-control rounded-3" placeholder="Phone Number" value="{{ old('phone') }}" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required>
                    </div>

                    <button class="btn btn-primary w-100 rounded-3 fw-bold">Create Account</button>

                    <div class="text-center mt-3">
                        <small>Already have an account? <a href="{{ route('doctor.login') }}" class="text-primary">Login here</a></small>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

{{-- Profile Image Preview Script --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview-image');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
