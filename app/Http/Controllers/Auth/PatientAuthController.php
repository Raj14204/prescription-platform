<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PatientAuthController extends Controller
{
    public function showLogin()
    {
        return view('patient.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('patient')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('patient.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('patient.auth.register');
    }

    // public function register(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'profile_image' => ['nullable', 'image', 'max:2048'], // optional image
    //         'name'          => ['required', 'string', 'max:255'],
    //         'age'           => ['required', 'numeric', 'min:0'],
    //         'email'         => ['required', 'email', 'unique:patients,email'],
    //         'phone'         => ['required', 'string', 'unique:patients,phone', 'max:20'],
    //         'password'      => ['required', 'string', 'min:6', 'confirmed'],
    //     ]);

    //     // Handle profile image
    //     // if ($request->hasFile('profile_image')) {
    //     //     $file = $request->file('profile_image');
    //     //     $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
    //     //     $file->storeAs('public/patients', $filename);
    //     //     $validatedData['profile_image'] = $filename;
    //     // }
    //     $imagePath = null;
    //     if ($request->hasFile('profile_image')) {
    //         $imagePath = $request->file('profile_image')
    //             ->store('patients', 'public');
    //     }
    //     // Hash the password
    //     $validatedData['password'] = Hash::make($validatedData['password']);

    //     Patient::create($validatedData);

    //     return redirect()->route('patient.login')->with('success', 'Account created successfully. You can now login.');
    // }
    public function register(Request $request)
    {
        // Validate input
        $validatedData = $request->validate([
            'profile_image' => ['nullable', 'image', 'max:2048'], // 2MB max
            'name'          => ['required', 'string', 'max:255'],
            'age'           => ['required', 'numeric', 'min:0'],
            'email'         => ['required', 'email', 'unique:patients,email'],
            'phone'         => ['required', 'string', 'unique:patients,phone', 'max:20'],
            'password'      => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Handle profile image if uploaded
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');

            // Generate a unique filename
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store the file in storage/app/public/patients
            $file->storeAs('patients', $filename, 'public');

            // Save the relative path in DB
            $validatedData['profile_image'] = 'patients/' . $filename;
        }

        // Hash password
        $validatedData['password'] = Hash::make($validatedData['password']);

        // Create patient
        Patient::create($validatedData);

        return redirect()->route('patient.login')
            ->with('success', 'Account created successfully. You can now login.');
    }

    public function logout(Request $request)
    {
        Auth::guard('patient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('patient.login');
    }
}
