@extends("../admin/master")
@section("content")
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-11 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h3 class="mb-4 text-center text-primary">Update Doctor</h3>

                <form method="post" action="{{ route('update', $d->id) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Doctor Name</label>
                        <input type="text" value="{{ $d->D_name }}" name="D_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor Email</label>
                        <input type="email" value="{{ $d->D_email }}" name="D_email" class="form-control" required>
                    </div>

                    {{-- ✅ Hidden password (not shown or sent unless changed) --}}
                    <div class="mb-3">
                        <label class="form-label">New Password (optional)</label>
                        <input type="password" name="D_password" class="form-control" placeholder="Leave blank to keep old password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor Specialization</label>
                        <input type="text" value="{{ $d->D_specialization }}" name="D_specialization" class="form-control" required>
                    </div>

                    {{-- ✅ City Dropdown --}}
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <select name="city_id" class="form-control" required>
                            <option value="">Select City</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->city_id }}" {{ $city->city_id == $d->city_id ? 'selected' : '' }}>
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label">Doctor Image</label>
                        <input type="file" name="D_image" class="form-control">
                        @if($d->D_image)
                            <img src="{{ asset('images/doctors/' . $d->D_image) }}" width="100" height="100" alt="Doctor Image" class="mt-2">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Update Doctor</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
