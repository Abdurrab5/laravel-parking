@extends('parkadmin/layout')
@section('page_title','Manage category')
@section('container')
    <h1 class="mb10">Category</h1>
    <a href="{{url('parkadmin/vehiclecategory')}}">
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
                                            <h3 class="text-center title-2">Add Category</h3>
                                        </div>
                                        <hr>
                                        <form action=" {{route('category.manage_category_process')}}" method="post" >
                                    @csrf
                                        <div class="form-group">
                                    <label>Vehicle Category Name</label>
                                    <input class="au-input au-input--full" type="text" name="name" placeholder="Name" value="{{$name}}" required>
                                </div>
								 @error('name')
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
