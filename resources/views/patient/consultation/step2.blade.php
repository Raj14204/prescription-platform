@extends('layouts.app')

@section('title', 'Consultation - Step 2')

@section('content')
<h3 class="mb-4">Step 2: Family Medical History</h3>

<x-alert />

<form action="{{ url('/patient/consult/'.$doctor->id.'/step2') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Family History (Diabetes)</label><br>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="diabetes" value="1" {{ (old('diabetes', session('consult_step2.diabetes')) == 1) ? 'checked' : '' }}>
            <label class="form-check-label">Diabetic</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="diabetes" value="0" {{ (old('diabetes', session('consult_step2.diabetes')) == 0) ? 'checked' : '' }}>
            <label class="form-check-label">Non-Diabetic</label>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Any Allergies?</label>
        <input type="text" name="allergies" class="form-control" placeholder="Eg: Dust, Peanuts" value="{{ old('allergies', session('consult_step2.allergies')) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Others</label>
        <input type="text" name="others" class="form-control" value="{{ old('others', session('consult_step2.others')) }}">
    </div>

    <button class="btn btn-primary w-100">Next → Step 3</button>
</form>
@endsection
