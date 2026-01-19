@extends('layouts.patient')

@section('title', 'Doctors')

@section('content')

<h3 class="mb-4">Find Your Doctor</h3>

{{-- Search --}}
<form method="GET" action="{{ route('patient.doctors') }}" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search doctors by name or specialty" value="{{ request('search') }}">
        <button class="btn btn-success" type="submit">Search</button>
    </div>
</form>

{{-- Carousel for featured doctors --}}
{{-- <div id="doctorCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($featuredDoctors as $index => $doc)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/' . $doc->profile_image) }}" class="d-block w-100" style="height:600px; object-fit:cover;" alt="{{ $doc->name }}">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                    <h5>{{ $doc->name }}</h5>
                    <p>{{ $doc->specialty }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#doctorCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#doctorCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div> --}}

{{-- Doctors Grid --}}
<div class="row">
    @foreach($doctors as $doc)
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <img src="{{ $doc->profile_image ? asset('storage/'.$doc->profile_image) : asset('images/default-avatar.jpg') }}" 
                     class="card-img-top" style="height:300px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5>{{ $doc->name }}</h5>
                    <p class="text-muted">{{ $doc->specialty }}</p>
                    <a href="{{ route('patient.consult.step1', $doc->id) }}" class="btn btn-success w-100">
                        Consult
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection
