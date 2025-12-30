@extends("./admin/master")
@section("content")
<!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-11 col-xl-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h3 class="mb-4 text-center text-primary">Add Doctor</h3>

                            @if(session('success'))

                            <p> {{ session('success')}}</p>
                            @endif

                            <form method="post" action="{{route('Doctor_add')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Doctor Name</label>
                                    <input type="text" name="D_name" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"></div>
                                         <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Doctor Email</label>
                                    <input type="email" name="D_email" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"></div>
                                         <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Doctor Password</label>
                                    <input type="text"name="D_password" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"></div>
                                         <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Doctor Specilization</label>
                                    <input type="text"  name="D_specialization"class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"></div>
                                      
                                         <div class="mb-3">
                                    <label for="city_id">City:</label>
    <select name="city_id" id="city_id" class="form-control" required>
        <option value="">Select City</option>
        @foreach($cities as $city)
            <option value="{{ $city->city_id }}">{{ $city->city_name }}</option>
        @endforeach
    </select>
                                        
                                         <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Doctor Image</label>
                                    <input type="file"  name="D_image"class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp"></div>
                                  
                                <button type="submit" class="btn btn-primary">Add Doctor</button>
                            </form>
                        </div>
                    </div>
                    </div>
                    </div>
 
                            

@endsection