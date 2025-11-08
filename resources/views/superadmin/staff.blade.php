@extends('superadmin/layout')
@section('page_title','Staff')
@section('container')
{{session('message')}}
<div style="text-align:right">
    <div class=" search inner-box">
		<form action="" method="GET"   >
	 <select type="search" class="form-group" name="search" id="search">
			<option selected value="">Select Parking:</option>		 
						
		 @foreach($data as $list)			
	<option  value="{{$list->parking_name}}">{{$list->parking_name}}</option>;
	
		@endforeach 

										
</select>
			<input type="submit" value="Search" />
			                       
		</form></div> </div> 			
    <h1 class="mb10">Staff</h1>
    <a href="staff/manage_staff">
        <button type="button" class="btn btn-success">
            Add Staff
        </button>
    </a>		
  
   
     
    <div class="row m-t-30">
        <div class="col-md-12">
            <!-- DATA TABLE-->
            <div class="table-responsive m-b-40">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                            <th>S.no</th>
							<th> Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Parking Area</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->name}}</td>
                            <td>{{$list->email}}</td>
                             <td>{{$list->role}}</td>
                            <td>{{$list->phone}}</td>
                            <td>{{$list->gender}}</td>
                             <td>{{$list->adress}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td>
                                <a href="{{url('superadmin/staff/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
                                <a href="{{url('superadmin/staff/manage_staff/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>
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
