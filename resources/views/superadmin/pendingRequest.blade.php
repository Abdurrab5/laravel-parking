@extends('superadmin/layout')
@section('page_title','Pending Request')
@section('container')
  
			                       
		 
   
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
                        @foreach($pending as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td>{{$list->owner_name}}</td>
                             <td>{{$list->location}}</td>
                            <td>{{$list->total_slot}}</td>
							<td>{{$list->status}}</td>
                            <td>
                             <a href="{{url('superadmin/approve/')}}/{{$list->id}}"><button type="button" class="btn btn-warning">Approve</button></a>
                                 
                                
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
