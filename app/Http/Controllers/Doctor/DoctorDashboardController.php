<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        $doctorId = auth()->guard('doctor')->id();

        $totalConsultations = Consultation::where('doctor_id', $doctorId)->count();

        $pending = Consultation::where('doctor_id', $doctorId)
            ->whereDoesntHave('prescription')
            ->count();

        $completed = Consultation::where('doctor_id', $doctorId)
            ->whereHas('prescription')
            ->count();

        return view('doctor.dashboard.index', compact('totalConsultations', 'pending', 'completed'));
    }
}
