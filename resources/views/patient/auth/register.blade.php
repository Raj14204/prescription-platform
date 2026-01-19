@extends('layouts.app')

@section('title', 'Patient Registration')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h3 class="mb-4 text-center">Patient Sign Up</h3>

        <x-alert />

        <form action="{{ route('patient.register') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Profile Image --}}
            <div class="mb-3 text-center">
                <img 
                    id="preview-image" 
                    src="{{ asset('images/default-avatar.jpg') }}" 
                    class="rounded-circle mb-2" 
                    width="100" 
                    height="100"
                >
                <input 
                    type="file" 
                    class="form-control @error('profile_image') is-invalid @enderror" 
                    name="profile_image" 
                    accept="image/*" 
                    onchange="previewImage(event)"
                >
                @error('profile_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Name --}}
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Age --}}
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input 
                    type="number" 
                    class="form-control @error('age') is-invalid @enderror" 
                    id="age" 
                    name="age" 
                    value="{{ old('age') }}" 
                    required
                    min="0"
                >
                @error('age')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input 
                    type="text" 
                    class="form-control @error('phone') is-invalid @enderror" 
                    id="phone" 
                    name="phone" 
                    value="{{ old('phone') }}" 
                    required
                >
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    required
                    minlength="6"
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
   <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" 
                       id="password_confirmation" name="password_confirmation" required minlength="6">
            </div>
            <button class="btn btn-success w-100">Register</button>
        </form>
    </div>
</div>

{{-- Image Preview Script --}}
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview-image');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
