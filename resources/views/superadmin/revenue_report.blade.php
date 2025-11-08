@extends('superadmin/layout')
@section('page_title','Parking Area')
@section('container')
  
   
    <div class="row m-t-30">
        <div class="col-md-12">
            <!-- DATA TABLE-->
            <div class="table-responsive m-b-40">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                            <th>S.no</th>
							<th>Parking Area Name</th>
                            
                             <th>Daily</th>
                              <th>Weekly</th>
                            <th>Monthly</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parking as $list)
                        <tr>
 <td> <a> {{$list->id}}</a></td>
                            <td>{{$list->parking_name}}</td>
                            
                             <td>
                                <a href="{{url('superadmin/revenue_report/date/0')}}/{{$list->id}}"><button type="button" class="btn btn-primary">Daily</button></a>
                             
                            </td>
                            <td>
                                <a href="{{url('superadmin/revenue_report/date/1')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Weekly</button></a>
                          </td><td>      <a href="{{url('superadmin/revenue_report/date/2')}}/{{$list->id}}"><button type="button" class="btn btn-success">Monthly</button></a>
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
