@extends('layouts.patient')


@section('content')
<h2>My Prescriptions</h2>

@if($prescriptions->isEmpty())
    <p>No prescriptions found.</p>
@else
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Date</th>
            <th>Doctor</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($prescriptions as $prescription)
            <tr>
                <td>{{ $prescription->created_at->format('d M Y') }}</td>
                <td>Dr. {{ $prescription->consultation->doctor->name }}</td>
                <td>
                    <a href="{{ route('patient.prescription.show', $prescription->id) }}">
                        View
                    </a>

                    @if($prescription->pdf_path)
                        | <a href="{{ asset('storage/' . $prescription->pdf_path) }}" target="_blank">
                            PDF
                          </a>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection
