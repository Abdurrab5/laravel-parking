@extends('parkadmin/layout')
@section('page_title','Parking Area')
@section('container')
 <div style="text-align:right">
    <div class=" search inner-box">
		<form action="" method="GET"   >
			<input type="seach" name="search" required="" placeholder="search by name" />
			<input type="submit" value="Search" />
			                       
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
                             <th>View Slots</th>
                              <th>delete</th>
                            <th>update</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parkingdata as $list)
                        <tr>
 <td> <a href="{{url('parkadmin/viewslots/')}}/{{$list->id}}"> {{$list->id}}</a></td>
                            <td>{{$list->parking_name}}</td>
                            <td>{{$list->owner_name}}</td>
                             <td>{{$list->location}}</td>
                            <td>{{$list->total_slot}}</td>
                             <td>
                                <a href="{{url('parkadmin/viewslots/')}}/{{$list->id}}"><button type="button" class="btn btn-primary">view slots</button></a>
                             
                            </td>
                            <td>
                                <a href="{{url('parkadmin/parking/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
                          </td><td>      <a href="{{url('parkadmin/parking/manage_parking/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>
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
