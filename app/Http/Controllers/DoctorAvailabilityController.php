<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorAvailability;
use App\Models\Doctor;

class DoctorAvailabilityController extends Controller
{
    // Show all availabilities of logged-in doctor
   public function index()
{
    $doctor_id = session()->get('doctor_id'); // logged-in doctor

    $doctor = Doctor::find($doctor_id); // <-- ERROR FIX LINE

    $availabilities = DoctorAvailability::where('doctor_id', $doctor_id)
                        ->orderBy('start_date', 'desc')
                        ->get();

    return view('doctor.availability.index', compact('availabilities', 'doctor'));
}


    // Show form to add availability
    public function create()
{
    $doctor = Doctor::find(session('doctor_id'));

    return view('doctor.availability.create', compact('doctor'));
}


    // Store new availability
    public function store(Request $request)
    {
        $doctor_id = session()->get('doctor_id');

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        DoctorAvailability::create([
            'doctor_id' => $doctor_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('availability.index')->with('success','Availability added successfully!');
    }

    // Edit availability
    public function edit($id)
{
    $doctor_id = session()->get('doctor_id');

    $doctor = Doctor::find($doctor_id); // <-- ERROR FIX

    $availability = DoctorAvailability::where('doctor_id', $doctor_id)->findOrFail($id);

    return view('doctor.availability.edit', compact('availability', 'doctor'));
}


    // Update availability
    public function update(Request $request, $id)
    {
        $doctor_id = session()->get('doctor_id');
        $availability = DoctorAvailability::where('doctor_id', $doctor_id)->findOrFail($id);

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $availability->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('availability.index')->with('success','Availability updated successfully!');
    }

    // Delete availability
    public function destroy($id)
    {
        $doctor_id = session()->get('doctor_id');
        $availability = DoctorAvailability::where('doctor_id', $doctor_id)->findOrFail($id);
        $availability->delete();

        return back()->with('success','Availability deleted successfully!');
    }
}
