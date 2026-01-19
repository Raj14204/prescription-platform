<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;


class PatientPrescriptionController extends Controller
{
    //

    public function index()
    {
        $prescriptions = Prescription::whereHas('consultation', function ($q) {
            $q->where('patient_id', Auth::id());
        })
            ->latest()
            ->get();

        return view('patient.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        // Make sure this prescription belongs to the logged-in patient
        if ($prescription->consultation->patient_id !== Auth::id()) {
            abort(403);
        }

        return view('patient.prescriptions.show', [
            'prescription' => $prescription,
            'doctor' => $prescription->consultation->doctor,
            'patient' => $prescription->consultation->patient,
        ]);
    }
}
