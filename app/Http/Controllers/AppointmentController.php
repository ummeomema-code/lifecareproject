<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    // Show appointment form
    public function create()
    {
        $doctors = Doctor::where('status', 1)->get(); 

        return view('user.appointment', compact('doctors'));
    }

    // AJAX → Return availability for selected doctor
    public function getAvailability($doctor_id)
    {
        $availability = DoctorAvailability::where('doctor_id', $doctor_id)->get();
        return response()->json($availability);
    }

    // Store appointment
    public function store(Request $request)
    {
        $request->validate([
            'P_name' => 'required',
            'P_email' => 'required|email',
            'P_phone' => 'required',
            'P_date' => 'required|date',
            'P_department' => 'required',
            'doctor_id' => 'required|exists:doctors,id'
        ]);

        // Validate date inside selected doctor's availability range
        $availability = DoctorAvailability::where('doctor_id', $request->doctor_id)
            ->where('start_date', '<=', $request->P_date)
            ->where('end_date', '>=', $request->P_date)
            ->first();

        if (!$availability) {
            return back()->with('error', 'Selected date is not available for this doctor.');
        }

        // Save appointment
        Appointment::create([
            'P_name' => $request->P_name,
            'P_email' => $request->P_email,
            'P_phone' => $request->P_phone,
            'P_date' => $request->P_date,
            'P_department' => $request->P_department,
            'doctor_id' => $request->doctor_id,
            'doctor_availability_id' => $availability->id, // auto fill
            'message' => $request->message
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }


    // List all appointments
    public function index()
    {
        $appointments = Appointment::with('doctor', 'availability')->get();
        return view('user.appointments_list', compact('appointments'));
    }

    // Delete appointment
    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Appointment deleted successfully!');
    }
    public function getDoctorDetails($id)
{
    $doctor = Doctor::find($id);

    if (!$doctor) {
        return response()->json(['error' => 'Doctor not found'], 404);
    }

    return response()->json([
        'specialization' => $doctor->D_specialization,
    ]);
}


public function viewDoctorAppointments()
{
    $doctorId = session('doctor_id'); // session se fetch

    if (!$doctorId) {
        return redirect()->route('doctor.login')->with('error', 'Please login first!');
    }

    $doctor = Doctor::find($doctorId); // <-- ERROR FIX LINE

    $appointments = Appointment::where('doctor_id', $doctorId)
                                ->orderBy('id', 'desc')
                                ->get();

    return view('doctor.appointments', compact('appointments', 'doctor'));
}


public function confirmDoctorAppointment($id)
{
    $doctorId = session('doctor_id'); // ensure doctor is logged in
    if (!$doctorId) return redirect()->route('doctor.login');

    Appointment::where('id', $id)->where('doctor_id', $doctorId)->update([
        'status' => 'accepted'
    ]);

    return redirect()->route('doctor.appointments.view')
                     ->with('success', 'Appointment accepted successfully!');
                     
}

public function cancelDoctorAppointment($id)
{
    $doctorId = session('doctor_id'); // ensure doctor is logged in
    if (!$doctorId) return redirect()->route('doctor.login');

    Appointment::where('id', $id)->where('doctor_id', $doctorId)->update([
        'status' => 'rejected'
    ]);

    return redirect()->route('doctor.appointments.view')
                     ->with('success', 'Appointment rejected successfully!');
}

}
