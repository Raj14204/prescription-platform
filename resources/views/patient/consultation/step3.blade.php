@extends('layouts.app')

@section('title', 'Consultation - Step 3')

@section('content')
<h3 class="mb-4">Step 3: Payment</h3>

<x-alert />

<div class="row">

    <!-- LEFT: QR Section -->
    <div class="col-md-6 text-center border-end">
        <h5>Scan and Pay using UPI App</h5>

        <img 
            src="{{ $qr_url }}" 
            alt="UPI QR" 
            class="img-fluid my-3"
            width="250"
        >

        <p class="fw-bold">or</p>
        <p>UPI ID: <strong>{{ $upi_id }}</strong></p>
    </div>

    <!-- RIGHT: Payment Details -->
    <div class="col-md-6 ps-4">
        <h5>Pay Using Any App</h5>

        <p class="display-6 fw-bold text-success">₹ {{ $amount_inr }}</p>
        <p class="text-muted">(After Payment)</p>

        <form action="{{ url('/patient/consult/'.$doctor->id.'/step3') }}" method="POST">
            @csrf

            <label class="form-label fw-bold">Enter Transaction ID*</label>
            <input type="text" name="transaction_id" class="form-control mb-3" required>

            <h6 class="mt-4">CONSENT FOR ONLINE CONSULTATION</h6>
            <p class="small text-muted" style="text-align: justify;">
                I HAVE UNDERSTOOD THAT THIS IS AN ONLINE CONSULTATION WITHOUT A PHYSICAL CHECKUP OF MY SYMPTOMS.
                THE DOCTOR RELIES ON MY DESCRIPTION OF THE PROBLEM OR SCANNED REPORTS PROVIDED BY ME.
                WITH THIS UNDERSTANDING, I GIVE MY CONSENT FOR ONLINE CONSULTATION.
            </p>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" required id="consentCheck">
                <label class="form-check-label" for="consentCheck">
                    YES, I ACCEPT
                </label>
            </div>

            <button class="btn btn-success w-100 py-2">Submit Appointment</button>
        </form>
    </div>

</div>
@endsection
