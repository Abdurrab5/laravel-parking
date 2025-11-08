@extends('parkadmin/layout')
@section('page_title','Parking Area Receipt')
@section('container')
  
    
   
    <div class="">
        <div class="">
            <!-- DATA TABLE-->
             
                <table class="table table-borderless table-data3">
                    <thead  >
                        <tr >
							
                <th style="background-color:black;color:white;width:100%">Vehicle Parking Receipt of <span style="color:lightblue;text-transform:uppercase;">{{$parking_name}} </span> </th>
							
                        </tr>
                        
                    </thead>
                    <tbody>
                        
                        <tr>
                        <td> Id</td>
						<td>{{$id}}</td></tr><tr>
                          <td>Name</td>  <td>{{$customer}}</td></tr><tr>
                            <td>Vehicle</td> <td>{{$vehicle}}</td></tr><tr>
							 <td>Parking</td><td>{{$parking_name}}</td></tr><tr>
                             <td>Date In</td> <td>{{$date_in}}</td></tr><tr>
							<td>Date Out</td><td>{{$date_out}}</td></tr><tr>
                             <td>Days</td> <td>{{$duration}}</td></tr><tr>
                          <td>Amount</td>  <td>{{$amount}}</td></tr> 
                              
                         
                           
						    

                       
                    </tbody>
                </table>
            
            <!-- END DATA TABLE-->
        </div>
    </div>
                        
@endsection
