@extends("../doctor/master")
@section("content")
<div class="container text-center bg-light rounded h-100 p-4 mt-3">
    <h2 class="text-primary">Welcome, {{ $doctor->D_name }}</h2>
    <p>Email: {{ $doctor->D_email }}</p>
    <p>Specialization: {{ $doctor->D_specialization }}</p>
    <p>City ID: {{ $doctor->city_id }}</p>
   
</div>

@endsection