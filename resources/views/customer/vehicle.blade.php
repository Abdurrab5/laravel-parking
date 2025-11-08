@extends('customer/layout')
@section('page_title','Vehicle')
@section('container')
 <div style="text-align:right">
    <div class=" search inner-box">
		<form action="" method="GET"   >
			<input type="seach" name="search" required="" placeholder="search by name" />
			<input type="submit" value="Search" />
			                       
		</form></div> </div> 
     <h1 class="mb10">Vehicle</h1>
    <div class="col-md-6"><a href=" vehicle/manage_vehicle">
        <button type="button" class="btn btn-success">
            Add Vehicle
        </button>
    </a></div> 
   
    <div class="row m-t-30">
        <div class="col-md-12">
            <!-- DATA TABLE-->
            <div class="table-responsive m-b-40">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                            <th>S.no</th>
							<th>Vehicle Category</th>
							<th>Vehicle Company name</th>
							<th>Vehicle Registration</th>
                            <th>Owner Name</th>
							<th>Phone</th>
                             <th>Action</th>
                             
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicledata as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->VehicleCategory}}</td>
							<td>{{$list->VehicleCompanyname}}</td>
							<td>{{$list->RegistrationNumber}}</td>
                            <td>{{$list->OwnerName}}</td>
                             <td>{{$list->OwnerContactNumber}}</td>
                             <td>
                                <a href="{{url('customer/vehicle/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
                                <a href="{{url('customer/vehicle/manage_vehicle/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>
                            </td>
                            
                        </tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
            <!-- END DATA TABLE-->
        </div>
    </div>
                        
@endsection
