
@extends('layouts.patient')


@section('content')
<h2>My Prescription</h2>

<p><strong>Doctor:</strong> Dr. {{ $doctor->name }}</p>
<p><strong>Date:</strong> {{ $prescription->created_at->format('d M Y') }}</p>

<hr>

<h4>Care to be Taken</h4>
<p>{{ $prescription->care_to_be_taken }}</p>

<h4>Medicines</h4>
<p>{{ $prescription->medicines ?? '—' }}</p>

@if($prescription->pdf_path)
    <a href="{{ asset('storage/' . $prescription->pdf_path) }}" target="_blank">
        Download PDF
    </a>
@endif
@endsection
