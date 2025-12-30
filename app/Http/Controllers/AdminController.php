<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\City;
use Illuminate\Support\Facades\Session; 
use Illuminate\Support\Facades\Auth; 
use App\Models\DoctorAvailability;
use App\Models\Appointment; 

class AdminController extends Controller
{
    // Show list of all doctors
    public function index()
    {
        $doct = Doctor::all();
        return view('admin.show', compact('doct'));
    }

    // Show form to add a new doctor
    public function create()
    {
        $cities = City::all();
        return view('admin.add', compact('cities'));
    }

    // Store new doctor to database
    public function store(Request $request)
    {
        $request->validate([
            'D_name' => 'required|string|max:50',
            'D_email' => 'required|email|max:50',
            'D_password' => 'required|string|min:6',
            'D_specialization' => 'required|string|max:50',
            'city_id' => 'required|exists:cities,city_id',
            'D_image' => 'nullable|image|max:2048'
        ]);

    

        $imageName = null;

        if ($request->hasFile('D_image')) {
            $imageName = time() . '.' . $request->D_image->extension();
            $request->D_image->move(public_path('images/doctors'), $imageName);
        }

         

        Doctor::create([
        'D_name' => $request->D_name,
        'D_email' => $request->D_email,
        'D_password' => bcrypt($request->D_password),
        'D_specialization' => $request->D_specialization,
        'city_id' => $request->city_id,
        'D_image' => $imageName,
        ]);

           return redirect('/show');

    //     // Redirecting to the correct named route
    //     return redirect('/doc_add')->with('success', 'Doctor added successfully!');
    }

    // Show form to edit existing doctor
    public function edit($id)
    {
        $d = Doctor::findOrFail($id);
        $cities = City::all();
        return view('admin.edit', compact('d', 'cities'));
    }

    // Update doctor info in database
    public function update(Request $request, $id)
    {
        $doc = Doctor::findOrFail($id);

        $request->validate([
            'D_name' => 'required|string|max:50',
            'D_email' => 'required|email|max:50',
            'D_password' => 'nullable|string|min:6',
            'D_specialization' => 'required|string|max:50',
            'city_id' => 'required|exists:cities,city_id',
            'D_image' => 'nullable|image|max:2048',
        ]);

        $doc->D_name = $request->D_name;
        $doc->D_email = $request->D_email;

        if ($request->filled('D_password')) {
            $doc->D_password = bcrypt($request->D_password);
        }

        $doc->D_specialization = $request->D_specialization;
        $doc->city_id = $request->city_id;

        if ($request->hasFile('D_image')) {
            $imageName = time() . '.' . $request->D_image->extension();
            $request->D_image->move(public_path('images/doctors'), $imageName);
            $doc->D_image = $imageName;
        }

        $doc->save();

        return redirect()->route('showcity')->with('success', 'Doctor updated successfully!');
    }

    // Delete doctor from database
    public function destroy($id)
    {
        $d = Doctor::findOrFail($id);
        $d->delete();
        return back()->with('success', 'Doctor deleted successfully!');
    }

    // Toggle doctor status (active/inactive)
    public function status($id)
    {
        $d = Doctor::findOrFail($id);
        $d->status = !$d->status;
        $d->save();
        return back();
    }
    // public function doctorprofile()
    
    // {
    //     return view("doctor.profile");
       
    // }
    // public function doctorupdate()
    
    // {
    //     return view("doctor.update");
       
    // }
    public function doctorUpdateForm($id)
{
    if (!session()->has('doctor_id')) {
        return redirect()->route('doctor.login');
    }

    $doctor = Doctor::findOrFail($id);

    return view('doctor.update', compact('doctor'));
}



public function doctorUpdateSubmit(Request $request, $id)
{
    $doc = Doctor::findOrFail($id);

    $request->validate([
        'D_name' => 'required|string|max:50',
        'D_email' => 'required|email|max:50',
        'D_password' => 'nullable|string|min:6',
        'D_specialization' => 'required|string|max:50',
    ]);

    $doc->D_name = $request->D_name;
    $doc->D_email = $request->D_email;

    if ($request->filled('D_password')) {
        $doc->D_password = bcrypt($request->D_password);
    }

    $doc->D_specialization = $request->D_specialization;

    $doc->save();

    return redirect()->route('doctorprofile')->with('success', 'Doctor updated successfully!');
}


public function doctorprofile()
{
    if (!session()->has('doctor_id')) {
        return redirect()->route('doctor.login');
    }

    // Sirf login doctor ka record
    $doctor = Doctor::find(session()->get('doctor_id'));

    return view('doctor.Profile', compact('doctor'));
}

public function history()
{
   // Logged-in user's email
    $userEmail = Auth::user()->email;

    // Only appointments for logged-in user
    $appointments = Appointment::with(['doctor', 'availability'])
                    ->where('P_email', $userEmail)
                    ->orderBy('id', 'desc')
                    ->get();


    return view('user.history', compact('appointments'));
}


}