@extends("../admin/master")
@section("content")
  <!-- Table Start -->
            <div class="container-fluid pt-4 px-4">
                 
                <div class="row g-4">
                <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h4 class="mb-4 text-center text-primary">DOCTOR DETAILS</h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            
                                            <th scope="col">Doctor_Name</th>
                                            <th scope="col">Doctor_Email</th>
                                            <th scope="col">Doctor_Password</th>
                                       
                                            <th scope="col"> Specilization</th>
                                            <!-- <th scope="col">Address</th>
                                            <th scope="col">Phone</th> -->
                                            <th scope="col">City</th>
                                            <!-- <th scope="col">Availability</th> -->
                                            <th scope="col">Image</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($doct as $d)
                                        <tr>
                                            
                                            <td>{{$d->D_name}}</td>
                                            <td>{{$d->D_email}}</td>
                                           
                                            <td>{{$d->D_password}}</td>
                                            <td>{{$d->D_specialization}}</td>
                                            <!-- <td>{{$d->D_address}}</td>
                                            <td>{{$d->D_phone}}</td> -->
                                            <td>{{ $d->city->city_name ?? 'N/A' }}</td>

                                           
                                            <td><img src="{{ asset('images/doctors/' . $d->D_image) }}" width="100" height="100" alt="Doctor Image">
                                            </td>
                                          <td><a href= "{{route('status',$d->id)}}" class="btn btn-sm btn btn-{{$d->status? 'success':'danger'}}">{{$d->status? 'Enable' :'Disable'}}</a></td>
                                            <td class="d-flex justify-content-center gap-2">
                                            <a href="{{route('Doctor_delete', $d->id)}}" class="btn btn-danger btn btn-sm">Delete</a>
                                            <a href="{{route('edit', $d->id)}}" class="btn btn-warning btn btn-sm ">Update</a>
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
            <!-- Table End -->
@endsection