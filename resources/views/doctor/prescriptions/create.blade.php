@extends('layouts.doctor')

@section('title', 'Write Prescription')

@section('content')
<h3 class="mb-3">Write Prescription</h3>

<div class="card p-4 shadow-sm">

    <h5>Patient: {{ $consultation->patient->name }}</h5>
    <p><strong>Illness:</strong> {{ $consultation->current_illness }}</p>
    <p><strong>Transaction ID:</strong> {{ $consultation->transaction_id }}</p>

    <hr>

    <form action="{{ route('doctor.prescription.store') }}" method="POST">
        @csrf

        <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">

        <div class="mb-3">
            <label class="form-label fw-bold">Care to be Taken *</label>
            <textarea name="care_to_be_taken" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Medicines</label>
            <textarea name="medicines" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-success">Save Prescription</button>
    </form>

</div>
@endsection
