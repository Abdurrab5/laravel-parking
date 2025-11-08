@extends('superadmin/layout')
@section('page_title','report')
@section('container')
 
    
   
    <div class="row m-t-30">
        <div class="col-md-12">
            <!-- DATA TABLE-->
			@if($date==1)
				
			<h2 style="background-color:lightblue;text-align:center"> Weekly Report</h2>
				@elseif($date==2)
				<h2 style="background-color:lightblue;text-align:center"> Monthly Report</h2>
			@else
			<h2 style="background-color:lightblue;text-align:center"> Daily Report</h2>
			@endif
            <div class="table-responsive  ">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                           
							<th>Name</th>
							 <th>Vehicle</th>
                           <th>Parking</th>
						    <th> Date in</th>
							 <th> Date out</th>
                           <th>Action</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
					 
                        @foreach($duration as $list)
                        <tr>
                            <td> {{$list->customer}}</td>
                            <td>{{$list->vehicle}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td> {{$list->date_in}}</td>
                            <td>{{$list->date_out}}</td>
                            <td>{{$list->amount}}</td>

							 


                          
                              
                        </tr>
						
                        @endforeach
						<tr  >
						<td colspan="5" style="background-color:#42f5d1;text-align:center">
						Total Amount</td><td style="background-color:#42f5d1">
                       {{$totalamount}}</td></tr>
                    </tbody>
                </table>
            </div>
            <!-- END DATA TABLE-->
        </div>
    </div>
                        
@endsection
