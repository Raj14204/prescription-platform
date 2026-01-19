@extends('layouts.patient')

@section('title', 'Dashboard')

@section('content')
<div class="row">
<div class="col-md-4 ">
    <div class="card shadow-sm text-center p-3">

        <img 
            src="{{ auth()->guard('patient')->user()->profile_image 
                ? asset('storage/' . auth()->guard('patient')->user()->profile_image)
                : asset('images/default-avatar.jpg') }}" 
            alt="Profile Image" 
            class="rounded-circle mb-3 mx-auto d-block"
            width="120" 
            height="120"
        >

        <h5>{{ auth()->guard('patient')->user()->name }}</h5>
        <p class="text-muted">Age: {{ auth()->guard('patient')->user()->age }}</p>
        <p class="text-muted">{{ auth()->guard('patient')->user()->email }}</p>

    </div>
</div>


    <div class="col-md-8">
        <div class="card shadow-sm p-4">
            <h4>Edit Profile</h4>
            <form action="{{ route('patient.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" id="profile_image" name="profile_image"
                           onchange="document.getElementById('preview-image').src = window.URL.createObjectURL(this.files[0])">
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" value="{{ auth()->guard('patient')->user()->name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" class="form-control" name="age" value="{{ auth()->guard('patient')->user()->age }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ auth()->guard('patient')->user()->email }}">
                </div>

                <button class="btn btn-success">Update Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
