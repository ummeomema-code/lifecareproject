
@extends("../doctor/master")
@section("content")
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-11 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h3 class="mb-4 text-center text-primary">Update Profile</h3>

                <form method="post" action="{{ route('doctor.update.submit', $doctor->id) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Doctor Name</label>
                        <input type="text" value="{{ $doctor->D_name }}" name="D_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor Email</label>
                        <input type="email" value="{{ $doctor->D_email }}" name="D_email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="D_password" class="form-control" placeholder="Enter new password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor Specialization</label>
                        <input type="text" value="{{ $doctor->D_specialization }}" name="D_specialization" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Doctor</button>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection