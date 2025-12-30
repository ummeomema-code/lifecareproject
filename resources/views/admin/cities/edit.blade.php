@extends("../admin/master")

@section('content')
<div class="container">
    <h2>Edit City</h2>

    <form action="{{ route('cities.update', $city->city_id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>City Name</label>
            <input type="text" name="city_name" class="form-control" value="{{ $city->city_name }}" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('cities.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
