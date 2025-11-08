@extends('customer/layout')
@section('page_title','Manage Vehicle')
@section('container')
    <h1 class="mb10">Vehicle</h1>
    <a href="{{url('customer/vehicle')}}">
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
                                            <h3 class="text-center title-2">Add vehicle</h3>
                                        </div>
                                        <hr>
                                        <form action=" {{route('vehicle.manage_vehicle_process')}}" method="post" >
                                    @csrf
                                        <div class="form-group">
										 <label>vehicle Category</label>
										<select class="au-input au-input--full" type="text" name="VehicleCategory" placeholder="Name" value="{{$VehicleCategory}}" required>
                                        <option> select category</option>
                                        @foreach($categorydata as $list)
								

										<option value="{{$list->name}}">{{$list->name}} </option>
										
                                     @endforeach
                                    </select>
                                </div>
								 @error('VehicleCategory')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror

								<div class="form-group">
                                    <label>vehicle  Companyname</label>
                                    <input class="au-input au-input--full" type="text" name="VehicleCompanyname" placeholder="Name" value="{{$VehicleCompanyname}}" required>
                                </div>
								 @error('VehicleCompanyname')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
												<div class="form-group">
                                    <label> Registration Number</label>
                                    <input class="au-input au-input--full" type="text" name="RegistrationNumber" placeholder="Name" value="{{$RegistrationNumber}}" required>
                                </div>
								 @error('RegistrationNumber')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
								<div class="form-group">
                                    <label>Owner Name </label>
                                    @foreach($customer as $list)
								

										 
										
                                    
                                    <input class="au-input au-input--full" value="{{$list->name}}" type="text" name="OwnerName" placeholder="Owner Name" required>
                                 @endforeach</div>
                                 @error('OwnerName')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                    <label>Owner ContactNumber </label>
                                    <input class="au-input au-input--full" value="{{$OwnerContactNumber}}" type="text" name="OwnerContactNumber" placeholder="Location" required>
                                </div>
                                 @error('OwnerContactNumber')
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
