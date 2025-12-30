@extends("../user/master")

@section('content')
<div class="container">
    <h2>Book Appointment</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('appointment.book') }}" method="post">
        @csrf

        {{-- Patient Info --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="P_name" class="form-control" 
                value="{{ Auth::check() ? Auth::user()->name : '' }}"
                placeholder="Your Name" required>
                     </div>
            <div class="col-md-4">
                <input type="email" name="P_email" class="form-control" 
                value="{{ Auth::check() ? Auth::user()->email : '' }}"
                placeholder="Your Email" required>
                     </div>
            <div class="col-md-4">
                <input type="tel" name="P_phone" class="form-control" placeholder="Your Phone" required>
            </div>
        </div>

        {{-- Doctor + Department --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <select name="doctor_id" class="form-select" id="doctorSelect" required>
                    <option value="">Select Doctor</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->D_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="P_department" id="P_department" class="form-control" placeholder="Department" required readonly>
                </div>

           

            <div class="col-md-4">
                {{-- Only enabled after doctor is selected --}}
                <input type="date" id="P_date" name="P_date" class="form-control" required disabled>
            </div>
        </div>

        {{-- Message --}}
        <div class="mb-3">
            <textarea name="message" class="form-control" rows="4" placeholder="Message (Optional)"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Book Appointment</button>
    </form>
</div>



{{-- 🔥 JAVASCRIPT SECTION --}}
<script>
document.getElementById("doctorSelect").addEventListener("change", function () {

    let doctorId = this.value;
    let dateInput = document.getElementById("P_date");

    if (!doctorId) {
        dateInput.disabled = true;
        dateInput.value = "";
        return;
    }

    // Fetch doctor's availability
    fetch(`/doctor/availability/${doctorId}`)
        .then(response => response.json())
        .then(data => {

            if (data.length === 0) {
                dateInput.disabled = true;
                dateInput.value = "";
                alert("This doctor has no availability.");
                return;
            }

            // For now using FIRST availability range
            let start_date = data[0].start_date;
            let end_date = data[0].end_date;

            dateInput.disabled = false;
            dateInput.min = start_date;
            dateInput.max = end_date;

            alert(`Available from ${start_date} to ${end_date}`);
        });
});
</script>
<script>
    document.getElementById("doctorSelect").addEventListener("change", function () {
    
        let doctorId = this.value;
        let dateInput = document.getElementById("P_date");
        let deptInput = document.getElementById("P_department");
    
        if (!doctorId) {
            dateInput.disabled = true;
            deptInput.value = "";
            dateInput.value = "";
            return;
        }
    
        // Fetch Doctor Department (Specialization)
        fetch(`/doctor/details/${doctorId}`)
            .then(response => response.json())
            .then(data => {
                deptInput.value = data.specialization;
            });
    
        // Fetch Doctor Availability
        fetch(`/doctor/availability/${doctorId}`)
            .then(response => response.json())
            .then(data => {
    
                if (data.length === 0) {
                    dateInput.disabled = true;
                    dateInput.value = "";
                    alert("This doctor has no availability.");
                    return;
                }
    
                let start_date = data[0].start_date;
                let end_date = data[0].end_date;
    
                dateInput.disabled = false;
                dateInput.min = start_date;
                dateInput.max = end_date;
            });
    });
    </script>
    

@endsection
