@extends('layouts.patient')

@section('title', 'Consultation - Step 1')

@section('content')
<h3 class="mb-4">Step 1: Illness & Surgery Details</h3>

<x-alert />

<form action="{{ url('/patient/consult/'.$doctor->id.'/step1') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Current Illness History</label>
        <textarea name="current_illness" class="form-control" rows="4" required>{{ old('current_illness', session('consult_step1.current_illness')) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Recent Surgery (Add time period)</label>
        <input type="text" name="recent_surgery" class="form-control" placeholder="Eg: Appendicitis surgery - 6 months ago" value="{{ old('recent_surgery', session('consult_step1.recent_surgery')) }}">
    </div>

    <button class="btn btn-primary w-100">Next → Step 2</button>
</form>
@endsection
