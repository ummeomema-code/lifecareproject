@extends("../doctor/master")


@section('content')
   @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

     <div class="container-fluid pt-4 px-4">
                 
                <div class="row g-4">
                <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h4 class="mb-4 text-center text-primary">Patient Appointments</h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Department</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($appointments as $appoint)
                <tr>
                    <td>{{ $appoint->id }}</td>
                    <td>{{ $appoint->P_name }}</td>
                    <td>{{ $appoint->P_email }}</td>
                    <td>{{ $appoint->P_phone }}</td>
                    <td>{{ $appoint->P_date }}</td>
                    <td>{{ $appoint->P_department }}</td>
                    <td>{{ $appoint->message ?? '-' }}</td>

                    <td>
                        @if($appoint->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($appoint->status == 'accepted')
                            <span class="badge bg-success">Accepted</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>

                    <td>
                        @if($appoint->status == 'pending')
                            {{-- Accept Button --}}
                            <form action="{{ route('doctor.appointments.confirm', $appoint->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button class="btn btn-success btn-sm">Accept</button>
                            </form>

                            {{-- Reject Button --}}
                            <form action="{{ route('doctor.appointments.cancel', $appoint->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @else
                            <span class="text-muted">No actions</span>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9">No appointments found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
</div>
@endsection
