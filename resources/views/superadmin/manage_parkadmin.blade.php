@extends('superadmin/layout')
@section('page_title','Manage Parking Area Admin')
@section('container')
    <h1 class="mb10">Profile Update</h1>
    <a href="{{url('superadmin/viewparkadmin')}}">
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
                                            <h3 class="text-center title-2">Update Profile</h3>
                                        </div>
                                        <hr>
                                        <form action=" {{route('manage_parkadmin')}}" method="post" >
                                    @csrf
                                        <div class="form-group">
                                    <label>Parking Area Admin Name</label>
                                    <input class="au-input au-input--full" type="text" name="name" placeholder="Name" value="{{$name}}" required>
                                </div>
								 @error('name')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror

								
								<div class="form-group">
                                    <label>Email </label>
                                    <input class="au-input au-input--full" value="{{$email}}" type="text" name="email" placeholder="Email" required>
                                </div>
                                 @error('email')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="au-input au-input--full" value="{{$password}}" type="text" name="password" placeholder="password" required>
                                </div>
                                 @error('password')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
								 <div class="form-group">
                                    <label>Address</label>
                                    <input class="au-input au-input--full" value="{{$address}}" type="text" name="address" placeholder="" required>
                                </div>
                                 @error('address')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
												<div class="form-group">
                                    <label>Phone</label>
                                    <input class="au-input au-input--full" value="{{$phone}}" type="text" name="phone" placeholder="" required>
                                </div>
                                 @error('phone')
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
