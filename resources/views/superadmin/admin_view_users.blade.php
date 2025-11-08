@extends('superadmin/layout')
@section('page_title','admin view users')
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
                            <th>id</th>
							<th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
							<th>Address</th>
							<th>Phone</th>
							<th>Action</th>
                             
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admin_view_users  as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                            <td>{{$list->name}}</td>
                            <td>{{$list->email}}</td>
							<td>{{$list->password}}</td>
							<td>{{$list->address}}</td>
							<td>{{$list->phone}}</td>
							 
                              
                            <td>
                                <a href="{{url('superadmin/user/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
                                <a href="{{url('superadmin/user/manage_user/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>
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
