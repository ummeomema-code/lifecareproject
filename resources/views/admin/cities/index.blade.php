@extends("../admin/master")
@section('content')
<div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h4 class="mb-4 text-center text-primary ">CITY LIST</h4>
                            <div class="table-responsive">
    <!-- <h2 class="text-center text-primary">City List</h2> -->
    <a href="{{ route('cities.create') }}" class="btn btn-primary mb-3 ">Add City</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th scope="col">City ID</th>
                <th scope="col">City Name</th>
                <th scope="col" width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cities as $city)
                <tr>
                    <td>{{ $city->city_id }}</td>
                    <td>{{ $city->city_name }}</td>
                    <td>
                        <a href="{{ route('cities.edit', $city->city_id) }}" class="btn btn-sm btn btn-primary">Edit</a>
                        <a href="{{ route('cities.delete', $city->city_id) }}" class="btn btn-sm btn btn-danger" onclick="return confirm('Delete this city?')">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $cities->links() }}
</div>
</div>
</div>
</div>
</div>

@endsection



