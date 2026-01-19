@extends('layouts.app')

@section('title', 'Home')

@section('content')

<style>
    .hero-section {
        min-height: 75vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: linear-gradient(135deg, #66d0ff 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 50px;
        box-shadow: 0 0 25px rgba(0,0,0,0.08);
    }

    .role-card {
        transition: 0.3s;
        border-radius: 15px;
        padding: 30px 20px;
    }

    .role-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .role-icon {
        font-size: 55px;
        color: #0d6efd;
    }

    .role-icon.patient {
        color: #28a745;
    }
</style>

<div class="container">

    {{-- Hero Section --}}
    <div class="hero-section text-center mt-4">

        <h1 class="fw-bold mb-3" style="font-size: 42px;">
            Online Prescription & Consultation Platform
        </h1>

        <p class="text-muted mb-5" style="font-size: 18px;">
            Connect with certified doctors anytime, receive digital prescriptions, and manage your health online.
        </p>

        <div class="row justify-content-center">

            {{-- Doctor Card --}}
            <div class="col-md-4 mb-3">
                <div class="card role-card shadow-sm text-center">
                    <div class="role-icon mb-3">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Doctor Portal</h4>
                    <p class="text-muted">Login to view consultations and write prescriptions for patients.</p>
                    <a href="{{ route('doctor.login') }}" class="btn btn-primary mt-2 px-4">
                        Doctor Login
                    </a>
                </div>
            </div>

            {{-- Patient Card --}}
            <div class="col-md-4 mb-3">
                <div class="card role-card shadow-sm text-center">
                    <div class="role-icon patient mb-3">
                        <i class="fa-solid fa-hospital-user"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Patient Portal</h4>
                    <p class="text-muted">Book consultations, upload symptoms, and access prescriptions.</p>
                    <a href="{{ route('patient.login') }}" class="btn btn-success mt-2 px-4">
                        Patient Login
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
