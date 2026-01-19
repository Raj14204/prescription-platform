<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoctorAuthController extends Controller
{
    public function showLogin()
    {
        return view('doctor.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('doctor')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('doctor.dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function showRegister()
    {
        return view('doctor.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'specialty'     => 'required|string|max:255',
            'experience'    => 'required|numeric',
            'email'         => 'required|email|unique:doctors,email',
            'phone'         => 'required|unique:doctors,phone',
            'password'      => 'required|min:6',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')
                ->store('doctors', 'public');
        }

        Doctor::create([
            'name'          => $request->name,
            'specialty'     => $request->specialty,
            'experience'    => $request->experience,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'password'      => Hash::make($request->password),
            'profile_image' => $imagePath,
        ]);

        return redirect()
            ->route('doctor.login')
            ->with('success', 'Account created successfully. Please login.');
    }

    public function logout(Request $request)
    {
        Auth::guard('doctor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('doctor.login');
    }
}
