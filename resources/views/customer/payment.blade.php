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
            <div class="table-responsive  ">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                            <th> Id</th>
							<th>Parking</th>
                            <th>Vehicle</th>
                           
                             
                            <th>Action</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payment as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->parking_name}}</td>
                            <td>{{$list->vehicle}}</td>
							
                             
                              
                         
                           
						    
                           <td>    
					   <a href="{{url('customer/receipt/')}}/{{$list->id}}"><button type="button" class="btn btn-primary">print</button></a>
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
