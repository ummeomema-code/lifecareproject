@extends("../doctor/master")

@section('content')

<div class="container-fluid pt-4 px-4">
                 
                <div class="row g-4">
                <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h4 class="mb-4 text-center text-primary">My Availabilities</h4>
                             <a href="{{ route('availability.create') }}" class="btn btn-primary mb-3">Add Availability</a>
                            <div class="table-responsive">
                                @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
                                <table class="table">
                                    <thead>
                                        <tr>
 <th>Start Date</th>
                <th>End Date</th>
                <th>Action</th>
            </tr>
        </thead>
<tbody>
            @foreach($availabilities as $av)
                <tr>
                    <td>{{ $av->start_date }}</td>
                    <td>{{ $av->end_date }}</td>
                    <td>
                        <a href="{{ route('availability.edit', $av->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('availability.delete', $av->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
</div>
</div>
</div>






@endsection
