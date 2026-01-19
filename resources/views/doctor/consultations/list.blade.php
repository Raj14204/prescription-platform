@extends('layouts.doctor')

@section('title', 'Consultations')

@section('content')
<h3 class="mb-4">Patient Consultations</h3>

@if($consultations->count() == 0)
    <div class="alert alert-info">No consultations found.</div>
@endif

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Patient</th>
            <th>Illness</th>
            <th>Payment</th>
            <th>Date</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($consultations as $c)
        <tr>
            <td>
                <strong>{{ $c->patient->name }}</strong><br>
                <small class="text-muted">{{ $c->patient->email }}</small>
            </td>

            <td>{{ Str::limit($c->current_illness, 40) }}</td>

            <td>
                <span class="badge bg-success">{{ $c->transaction_id }}</span>
            </td>

            <td>{{ $c->created_at->format('d M Y') }}</td>

            <td>
                @if($c->prescription)
                    <a href="{{ route('doctor.prescription.edit', $c->prescription->id) }}" 
                       class="btn btn-warning btn-sm">
                        Edit Prescription
                    </a>
                @else
                    <a href="{{ route('doctor.prescription.create', $c->id) }}" 
                       class="btn btn-primary btn-sm">
                        Write Prescription
                    </a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
