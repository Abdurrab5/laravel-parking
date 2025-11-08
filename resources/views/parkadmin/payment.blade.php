@extends('parkadmin/layout')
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
                            <th> Id</th>
							<th>Name</th>
                            <th>Vehicle</th>
                            <th>Parking</th>
                            <th>Days</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payment as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->customer}}</td>
                            <td>{{$list->vehicle}}</td>
							<td>{{$list->parking_name}}</td>
                            <td>{{$list->duration}}</td>
                            <td>{{$list->amount}}</td>
                              
                         
                           
						    
                           <td>    
					   <a href="{{url('parkadmin/payment/')}}/{{$list->id}}"><button type="button" class="btn btn-primary">print</button></a>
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
