@extends('superadmin/layout')
@section('page_title','Parking Area')
@section('container')
  
			</form></div> </div> 
    <h1 class="mb10">Parking Area</h1>
    <div class="col-md-6"><a href="parking/manage_parking">
        <button type="button" class="btn btn-success">
            Add Parking Area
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
							<th>Parking Area Name</th>
                            <th>Owner Name</th>
                            <th>Location</th>
                            <th>capacity</th>
							<th>status</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parkingdata as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td>{{$list->owner_name}}</td>
                             <td>{{$list->location}}</td>
                            <td>{{$list->total_slot}}</td>
							<td>{{$list->status}}</td>
                            <td>
                             <a href="{{url('superadmin/parking/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
                                <a href="{{url('superadmin/parking/manage_parking/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>
                                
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
