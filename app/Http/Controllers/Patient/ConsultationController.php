<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Doctor;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    // Step 0: List all doctors
    public function doctorsList()
    {
        $doctors = Doctor::all();
        return view('patient.doctors.list', compact('doctors'));
    }

    // Step 1: Show illness & surgery form
    public function step1($doctorId)
    {
        $doctor = Doctor::findOrFail($doctorId);
        return view('patient.consultation.step1', compact('doctor'));
    }

    // Step 1: Store illness & surgery data in session
    public function storeStep1(Request $request, $doctorId)
    {
        $request->validate([
            'current_illness' => 'required|string',
            'recent_surgery'  => 'nullable|string',
        ]);

        session([
            'consult_step1' => [
                'doctor_id'       => $doctorId,
                'current_illness' => $request->current_illness,
                'recent_surgery'  => $request->recent_surgery,
            ]
        ]);

        return redirect()->route('patient.consult.step2', $doctorId);
    }

    // Step 2: Show family medical history
    public function step2($doctorId)
    {
        $doctor = Doctor::findOrFail($doctorId);
        return view('patient.consultation.step2', compact('doctor'));
    }

    // Step 2: Store family medical history in session
    public function storeStep2(Request $request, $doctorId)
    {
        $request->validate([
            'diabetes'  => 'required|in:0,1',
            'allergies' => 'nullable|string',
            'others'    => 'nullable|string',
        ]);

        session([
            'consult_step2' => [
                'diabetes'  => $request->diabetes,
                'allergies' => $request->allergies,
                'others'    => $request->others,
            ]
        ]);

        return redirect()->route('patient.consult.step3', $doctorId);
    }

    // Step 3: Show payment form

    public function step3($doctorId)
    {
        $doctor = Doctor::findOrFail($doctorId);

        $upi_id = "majalkarprathamesh14@okhdfcbank";   // ✔ correct UPI ID
        $amount_inr = 600;

        // Build correct UPI URL
        $upi_url = "upi://pay?pa={$upi_id}&pn=" . urlencode("Doctor Consultation") . "&am={$amount_inr}&cu=INR";

        // Working QR generator API
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upi_url);

        return view(
            "patient.consultation.step3",
            compact("doctorId", "amount_inr", "upi_id", "qr_url", "doctor")
        );
    }




    // Step 3: Store final consultation & payment info
    public function storeStep3(Request $request, $doctorId)
    {
        $request->validate([
            'transaction_id' => 'required|string',
        ]);

        $step1 = session('consult_step1');
        $step2 = session('consult_step2');

        // Create consultation
        $consultation = new Consultation();
        $consultation->doctor_id       = $doctorId;
        $consultation->patient_id      = auth()->guard('patient')->id();
        $consultation->current_illness = $step1['current_illness'] ?? null;
        $consultation->recent_surgery  = $step1['recent_surgery'] ?? null;
        $consultation->diabetes        = $step2['diabetes'] ?? null;
        $consultation->allergies       = $step2['allergies'] ?? null;
        $consultation->others          = $step2['others'] ?? null;
        $consultation->transaction_id  = $request->transaction_id;
        $consultation->save();

        // Clear session
        session()->forget(['consult_step1', 'consult_step2']);

        return redirect()->route('patient.consult.success');
    }

    // Consultation success page
    public function success()
    {
        return view('patient.consultation.success');
    }
}
