@extends("../admin/master")

@section('content')
<div class="container">
    <h2>Add City</h2>

    <form action="{{ route('cities.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>City Name</label>
            <input type="text" name="city_name" class="form-control" required>
        </div>
        <button class="btn btn-success">Save</button>
        <a href="{{ route('cities.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
