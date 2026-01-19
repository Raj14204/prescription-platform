@extends('layouts.app')

@section('title', 'Consultation Completed')

@section('content')
<div class="text-center p-5">
    <h2 class="text-success mb-4">Consultation Submitted Successfully!</h2>
    <p>Your doctor will review your request and send the prescription soon.</p>

    <a href="{{ route('patient.dashboard') }}" class="btn btn-primary mt-4">
        Go to Dashboard
    </a>
</div>
@endsection
