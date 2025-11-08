@extends('customer/layout')
@section('page_title','Parking Area')
@section('container')
 <div style="text-align:right">
    <div class=" search inner-box">
		<form action="" method="GET"   >
			<input type="seach" name="search" required="" placeholder="search by name" />
			<input type="submit" value="Search" />
			                       
		</form></div> </div> 
    
   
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
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parkingdata as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td>{{$list->owner_name}}</td>
                             <td>{{$list->location}}</td>
                         <td>
                         {{$list->total_slot}}</td>
                           <td>
                                <a href="{{url('customer/viewslots/')}}/{{$list->id}}"><button type="button" class="btn btn-primary">view slots</button></a>
                             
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
