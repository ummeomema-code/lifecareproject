@extends("../doctor/master")

@section('content')
 <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-11 col-xl-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h3 class="mb-4 text-center text-primary">Add Availability</h3>
<form action="{{ route('availability.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn btn-md">Add</button>
    </form>
</div>
</div>
</div>
</div>
@endsection
