@extends('layouts.doctor')

@section('title', 'Doctor Dashboard')

@section('content')
<h3 class="mb-4">Welcome, Dr. {{ auth()->guard('doctor')->user()->name }}</h3>

<div class="row g-4">

    {{-- Total Consultations --}}
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center border-start border-4 border-primary">
            <h4 class="fw-bold">{{ $totalConsultations }}</h4>
            <p class="text-muted mb-0">Total Consultations</p>
        </div>
    </div>

    {{-- Pending Prescriptions --}}
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center border-start border-4 border-warning">
            <h4 class="fw-bold">{{ $pending }}</h4>
            <p class="text-muted mb-0">Pending Prescriptions</p>
        </div>
    </div>

    {{-- Completed Prescriptions --}}
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center border-start border-4 border-success">
            <h4 class="fw-bold">{{ $completed }}</h4>
            <p class="text-muted mb-0">Prescriptions Completed</p>
        </div>
    </div>

</div>

<div class="mt-4">
    <a href="{{ route('doctor.consultations') }}" class="btn btn-primary px-4">
        View Consultations
    </a>
</div>
@endsection
