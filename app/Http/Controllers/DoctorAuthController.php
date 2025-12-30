<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class DoctorAuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('doctor.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'D_email' => 'required|email',
            'D_password' => 'required',
        ]);

        $doctor = Doctor::where('D_email', $request->D_email)->first();

        if ($doctor && Hash::check($request->D_password, $doctor->D_password)) {
            // ✅ Store doctor info in session
            Session::put('doctor_id', $doctor->id);
            Session::put('doctor_name', $doctor->D_name);

            return redirect()->route('doctor.dashboard');
        }

        return back()->with('error', 'Invalid email or password!');
    }

    // Dashboard
    public function dashboard()
    {
        if (!Session::has('doctor_id')) {
            return redirect()->route('doctor.login')->with('error', 'Please login first!');
        }

        $doctor = Doctor::find(Session::get('doctor_id'));
        return view('doctor.dashboard', compact('doctor'));
    }

    // Logout
    public function logout()
    {
        Session::forget(['doctor_id', 'doctor_name']);
        return redirect()->route('doctor.login')->with('success', 'Logged out successfully!');
    }

    // Book appointment (optional)
    public function bookAppointment(Request $request)
    {
        $request->validate([
            'P_name' => 'required',
            'P_email' => 'required|email',
            'P_phone' => 'required',
            'P_date' => 'required',
            'P_department' => 'required',
            'P_doctor' => 'required',
        ]);

        \DB::table('patients')->insert([
            'P_name'        => $request->P_name,
            'P_email'       => $request->P_email,
            'P_phone'       => $request->P_phone,
            'P_date'        => $request->P_date,
            'P_department'  => $request->P_department,
            'P_doctor'      => $request->P_doctor,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return back()->with('success', 'Appointment booked successfully!');
    }
}
