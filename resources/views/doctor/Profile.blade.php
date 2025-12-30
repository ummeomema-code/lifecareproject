@extends("../doctor/master")
@section("content")
 <!-- Table Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h4 class="mb-4 text-center text-primary">DOCTOR PROFILE</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Doctor_Name</th>
                                <th>Doctor_Email</th>
                                <th>Doctor_Password</th>
                                <th>Specialization</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $doctor->D_name }}</td>
                                <td>{{ $doctor->D_email }}</td>
                                <td>{{ $doctor->D_password }}</td>
                                <td>{{ $doctor->D_specialization }}</td>
                                <td class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('doctor.update', $doctor->id) }}" class="btn btn-warning btn-sm">Update</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
 <!-- Table End -->
@endsection
