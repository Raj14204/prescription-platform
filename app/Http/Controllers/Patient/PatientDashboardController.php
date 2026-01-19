<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Doctor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PatientDashboardController extends Controller
{
    //
    public function index()
    {
        return view('patient.dashboard');
    }

    // Doctors page
    public function doctors(Request $request)
    {
        $search = $request->input('search');
        $query = Doctor::query();

        if ($search) {
            $query->where('name', 'like', "%$search%")
                ->orWhere('specialty', 'like', "%$search%");
        }

        $doctors = $query->get();

        // Featured doctors for carousel
        $featuredDoctors = Doctor::latest()->take(5)->get();

        return view('patient.doctors.list', compact('doctors', 'featuredDoctors'));
    }
    // public function updateProfile(Request $request)
    // {
    //     $patient = auth()->guard('patient')->user();

    //     $validatedData = $request->validate([
    //         'profile_image' => ['nullable', 'image', 'max:2048'],
    //         'name' => ['required', 'string', 'max:255'],
    //         'age' => ['required', 'numeric', 'min:0'],
    //         'email' => ['required', 'email', 'unique:patients,email,' . $patient->id],
    //         'phone' => ['required', 'string', 'max:20', 'unique:patients,phone,' . $patient->id],
    //     ]);
    //     $imagePath = null;
    //     // Handle profile image upload
    //     if ($request->hasFile('profile_image')) {
    //         if ($patient->profile_image) {
    //             Storage::delete($patient->profile_image);
    //         }

    //         // Store in 'storage/app/public/patients'
    //         $validatedData['profile_image'] = $request->file('profile_image')->store('patients', 'public');
    //     }

    //     $patient->update($validatedData);

    //     return back()->with('success', 'Profile updated successfully.');
    // }
    public function updateProfile(Request $request)
    {
        $patient = auth()->guard('patient')->user();

        // Validate input
        $validatedData = $request->validate([
            'profile_image' => ['nullable', 'image', 'max:2048'], // 2MB max
            'name'          => ['required', 'string', 'max:255'],
            'age'           => ['required', 'numeric', 'min:0'],
            'email'         => ['required', 'email', 'unique:patients,email,' . $patient->id],
            'phone'         => ['required', 'string', 'max:20', 'unique:patients,phone,' . $patient->id],
        ]);

        // Handle new profile image
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');

            // Delete old image if exists
            if ($patient->profile_image && Storage::disk('public')->exists($patient->profile_image)) {
                Storage::disk('public')->delete($patient->profile_image);
            }

            // Generate unique filename
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store in 'storage/app/public/patients'
            $file->storeAs('patients', $filename, 'public');

            // Save relative path in DB
            $validatedData['profile_image'] = 'patients/' . $filename;
        }

        // Update patient
        $patient->update($validatedData);

        return back()->with('success', 'Profile updated successfully.');
    }
}
