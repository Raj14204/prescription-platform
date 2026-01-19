@extends('layouts.doctor')

@section('title', 'Edit Prescription')

@section('content')
<h3 class="mb-3">Edit Prescription</h3>

<div class="card p-4 shadow-sm">

    <h5>Patient: {{ $consultation->patient->name }}</h5>
    <p><strong>Illness:</strong> {{ $consultation->current_illness }}</p>

    <hr>

    <form action="{{ route('doctor.prescription.update', $prescription->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Care to be Taken *</label>
            <textarea name="care_to_be_taken" class="form-control" rows="3" required>{{ $prescription->care_to_be_taken }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Medicines</label>
            <textarea name="medicines" class="form-control" rows="3">{{ $prescription->medicines }}</textarea>
        </div>

        <button class="btn btn-success">Update Prescription</button>

        @if($prescription->pdf_path)
            <a href="{{ asset('storage/' . $prescription->pdf_path) }}" target="_blank"
               class="btn btn-outline-primary ms-3">
               View PDF
            </a>
        @endif

    </form>

</div>
@endsection
