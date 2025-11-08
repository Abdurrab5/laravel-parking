@extends('parkadmin/layout')
@section('page_title','Manage Staff')
@section('container')
{{session('message')}}  
    <h1 class="mb10">Manage Staff</h1>
    <a href="{{url('parkadmin/staff')}}">
        <button type="button" class="btn btn-success">
            Back
        </button>
    </a>
     <div class="row m-t-30">
        <div class="col-md-12">
        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-body">
                                        <div class="card-title">
                                            <h3 class="text-center title-2">Add Staff</h3>
                                        </div>
                                        <hr>
                                        <form action=" {{route('staff.manage_staff_process')}}" method="post" >
                                    @csrf
                                        <div class="form-group">
                                    <label>Staff Name</label>
                                    <input class="au-input au-input--full" type="text" name="name" placeholder="Name" value="{{$name}}" required>
                                </div>
								 @error('name')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror

								
								<div class="form-group">
                                    <label>Email</label>
                                    <input class="au-input au-input--full" value="{{$email}}" type="text" name="email" placeholder="Address" required>
                                </div>
                                 @error('email')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                    <label>Role</label>
                                    <input class="au-input au-input--full" value="{{$role}}" type="text" name="role" placeholder="Role" required>
                                </div>
                                 @error('role')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
								<div class="form-group">
                                    <label> Phone</label>
                                    <input class="au-input au-input--full"  value="{{$phone}}" type="text" name="phone" placeholder="phone" required>
                                </div>
								
                                 @error('phone')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                                <div class="form-group">
    <label for="gender">Gender:</label>
    <div class="form-check">
      
        <input type="radio" class="form-check-input" id="radio1" name="gender" value="male" checked>Male
     <br>
        <input type="radio" class="form-check-input" id="radio2" name="gender" value="female">Female
     
    </div>
  </div>
                                    
								
                                 @error('gender')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                    <label> Address</label>
                                    <input class="au-input au-input--full"  value="{{$adress}}" type="text" name="adress" placeholder="Address" required>
                                </div>
								
                                 @error('adress')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
 
        

  

                   <div class="form-group">

                 <label> Parking Area</label>

<select class="au-input au-input--full" type="text" name="parking_name" placeholder="Parking Area" required>

@foreach($parking_name as $list)
<option value="{{$list->parking_name}}">{{$list->parking_name}}"</option>
  @endforeach 
</select>
                
                  </div>
								
                              

                                
                                 @error('parking_name')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror

								<div class="form-group">
 <button id="payment-button" type="submit" class="btn btn-lg btn-info btn-block">
	Submit
          </button>
                        <input type="hidden" name="id" value="{{$id}}"/>                    </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                           
                           
                            
                            
                            
                            
                        </div>
                        
        </div>
    </div>
                        
@endsection
