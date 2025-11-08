@extends('Customer/layout')
@section('page_title','View Slots')
@section('container')
 <div style="text-align:right">
     <div class="row m-t-30">
        <div class="col-md-12">
            <!-- DATA TABLE-->
            <div class="table-responsive m-b-40">
                <table class="table table-borderless table-data3">
                    
                    <tbody>
                        @foreach($viewslots as $list)
                        <tr>
						 
                        @if($list->status==1) 
<td rowspan="2"><a href="{{url('customer/bookslots/')}}/{{$list->id}}" role="button" class="btn btn-block btn-danger">

Slot No: {{$list->slot_no}} </a></td>
    
                           
                   @else       
	<td rowspan="2"><a href="{{url('customer/bookslots/')}}/{{$list->id}}" role="button" class="btn btn-block btn-success">
    
 Slot No: {{$list->slot_no}}</a></td>
                             
						@endif	 
                               
                                  
                        </tr>
                        @endforeach
                     <h1 style="text-align:left;text-transform:uppercase">  {{$list->parking_name}}</h1>
					
                    </tbody>
                </table>
            </div>
            <!-- END DATA TABLE-->
        </div>
    </div>
                        
@endsection
