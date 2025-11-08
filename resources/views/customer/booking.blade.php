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
                            <th>Booking Id</th>
							<th>Name</th>
                            <th>Vehicle Registration</th>
                            <th>Parking</th>
                            <th>Parking owner</th>
                            <th>Slot No</th>
                            <th>Date in</th>
                            <th>Date Out</th>
							 <th>Status</th>
							<th>Action</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($booking as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->customer}}</td>
                            <td>{{$list->vehicle_no}}</td>
							<td>{{$list->parking_name}}</td>
                            <td>{{$list->owner_name}}</td>
                            <td>{{$list->slot_no}}</td>
                             <td>{{$list->date_in}}</td>
							  <td>{{$list->date_out}}</td>
                             <td>{{$list->status}}</td>
                         
                           
						   @if($list->date_out=='')
                           <td>    
					   <a href="{{url('customer/exitslots/')}}/{{$list->id}}"><button type="button" class="btn btn-primary">Exit Vehicle</button></a>
                           </td> 
							@else
							<td>	</td> 


                           @endif
                              
                        </tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
            <!-- END DATA TABLE-->
        </div>
    </div>
                        
@endsection
