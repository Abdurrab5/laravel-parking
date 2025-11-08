@extends('parkadmin/layout')
@section('page_title','Manage Parking Area')
@section('container')
    <h1 class="mb10">Parking Area Registration</h1>
    <a href="{{url('parkadmin/parking')}}">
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
                                            <h3 class="text-center title-2">Add Parking</h3>
                                        </div>
                                        <hr>
                                        <form action=" {{route('parking.manage_parking_process')}}" method="post" >
                                    @csrf
                                        <div class="form-group">
                                    <label>Parking Area Name</label>
                                    <input class="au-input au-input--full" type="text" name="parking_name" placeholder="Name" value="{{$parking_name}}" required>
                                </div>
								 @error('parking_name')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror

								
								<div class="form-group">
                                    <label>Owner Name </label>
                                     @foreach($parkadmin as $list) 
                                    <input class="au-input au-input--full" value="{{$list->name}}" type="text" name="owner_name" placeholder="Owner Name" required>
                                @endforeach
                                </div>
                                 @error('owner_name')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
                                                <div class="form-group">
                                    <label>Location</label>
                                    <input class="au-input au-input--full" value="{{$location}}" type="text" name="location" placeholder="Location" required>
                                </div>
                                 @error('location')
                                                <div class="alert alert-danger" role="alert">
                                                    {{$message}}		
                                                </div>
                                                @enderror
								<div class="form-group">
                                    <label> Total Slot</label>
                                    <input class="au-input au-input--full"  value="{{$total_slot}}" type="text" name="total_slot" placeholder="Slots" required>
                                </div>
								
                                 @error('total_slot')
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
