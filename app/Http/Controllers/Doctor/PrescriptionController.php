<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Prescription;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Facades\Storage;

class PrescriptionController extends Controller
{
    // List of consultations
    public function consultations()
    {
        $consultations = Consultation::where('doctor_id', auth()->guard('doctor')->id())
            ->with('patient', 'prescription')
            ->latest()
            ->get();

        return view('doctor.consultations.list', compact('consultations'));
    }

    // Show prescription create form
    public function create($id)
    {
        $consultation = Consultation::findOrFail($id);

        // If prescription exists, redirect to edit page
        if ($consultation->prescription) {
            return redirect()->route('doctor.prescription.edit', $consultation->prescription->id);
        }

        return view('doctor.prescriptions.create', compact('consultation'));
    }

    // Store prescription and generate PDF
    public function store(Request $request)
    {
        $data = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'care_to_be_taken' => 'required|string',
            'medicines' => 'nullable|string',
        ]);

        // Create Prescription
        $prescription = Prescription::create($data);

        // Generate PDF
        $pdf = PDF::loadView('doctor.prescriptions.pdf_view', [
            'prescription' => $prescription,
            'consultation' => $prescription->consultation,
            'doctor' => $prescription->consultation->doctor,
            'patient' => $prescription->consultation->patient,
        ]);

        $filename = 'prescription_' . time() . '.pdf';
        $path = 'prescriptions/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        // Save PDF path
        $prescription->update(['pdf_path' => $path]);

        return redirect()->route('doctor.consultations')
            ->with('success', 'Prescription created successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $prescription = Prescription::findOrFail($id);
        $consultation = $prescription->consultation;

        return view('doctor.prescriptions.edit', compact('prescription', 'consultation'));
    }

    // Update prescription + regenerate PDF
    public function update(Request $request, $id)
    {
        $prescription = Prescription::findOrFail($id);

        $data = $request->validate([
            'care_to_be_taken' => 'required|string',
            'medicines' => 'nullable|string',
        ]);

        $prescription->update($data);

        // Regenerate PDF
        $pdf = PDF::loadView('doctor.prescriptions.pdf_view', [
            'prescription' => $prescription,
            'consultation' => $prescription->consultation,
            'doctor' => $prescription->consultation->doctor,
            'patient' => $prescription->consultation->patient,
        ]);

        $filename = 'prescription_' . time() . '.pdf';
        $path = 'prescriptions/' . $filename;

        // Replace old file
        Storage::disk('public')->put($path, $pdf->output());
        $prescription->update(['pdf_path' => $path]);

        return redirect()->route('doctor.consultations')
            ->with('success', 'Prescription updated successfully.');
    }
}
