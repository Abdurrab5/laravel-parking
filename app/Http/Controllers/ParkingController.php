<?php

namespace App\Http\Controllers;

use App\Models\parking;
use App\Models\slot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ParkingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request['search'] ?? "";
       // return $request->post();
       if($search != ""){
            $result['data']=parking::where('parking_name','LIKE','%'.$search.'%')->get();
        }else{
			if($request->session()->has('Customer_LOGIN')){
				
				// $arr=DB::table('customers')->where(['id'=>$request->session()->get('Customer_ID')])->get();
				//$result['address']=$arr['0']->address;
			 
			//$result['parkingdata']=parking:: where(['location'=>$result['address'],'status'=>'approve'])->get();
			// return view('customer/parking_area',$result);
            
        }elseif($request->session()->has('SUPER_ADMIN_LOGIN')){
				
			    $result['parkingdata']=parking::all();
			 return view('superadmin/parking_area',$result);
            
        }else{
             $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
				$result['name']=$arr['0']->name;
        $result['parkingdata']=parking::where(['owner_name'=>$result['name'],'status'=>'approve'])->get();
		}
             
        }
         if($request->session()->has('Customer_LOGIN')){
              $result['parkingdata']=parking::all();
			 return view('customer/parking_area',$result);
            
        }else{
        return view('parkadmin/parking_area',$result);
		}
        
    }
     public function manage_parking(Request $request,$id='')
    {
        if($id>0){
            $arr=parking::where(['id'=>$id])->get(); 

            $result['parking_name']=$arr['0']->parking_name;
            $result['owner_name']=$arr['0']->owner_name;
            $result['location']=$arr['0']->location;
            $result['total_slot']=$arr['0']->total_slot;
            $result['id']=$arr['0']->id;
        }else{
            $result['parking_name']='';
            $result['owner_name']='';
            $result['location']='';
            $result['total_slot']='';
            $result['id']='';
            
        }
        $result['parkadmin']=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
         if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return  view('superadmin/manage_parking',$result);
            
        }else{
        return view('parkadmin/manage_parking',$result);
        }
        
    }

    
     public function manage_parking_process(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            'parking_name'=>'required',
            'owner_name'=>'required',
            'location'=>'required',
            'total_slot'=>'required',
             
              
        ]);

        if($request->post('id')>0){
            $model=parking::find($request->post('id'));
        $model->parking_name=$request->post('parking_name');
        $model->owner_name=$request->post('owner_name');
        $model->location=$request->post('location');
        $model->total_slot=$request->post('total_slot');
        $model->status='pending';
        $model->save();
            $msg="parking updated";
        }else{
            
			 $model=new parking();
        $model->parking_name=$request->post('parking_name');
        $model->owner_name=$request->post('owner_name');
        $model->location=$request->post('location');
        $model->total_slot=$request->post('total_slot');
        $model->status='pending';
        $model->save();
            $msg="parking inserted";
               
for( $i = 1; $i <= $request->post('total_slot'); $i++){
              $model=new slot();        
              $model->slot_no=$i;
              $model->parking_name=$request->post('parking_name');
                 $model->status='0';
                  $model->save();
                     
                }
                 
        }
       
        
        $request->session()->flash('message',$msg);
         if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return   redirect('superadmin/parking');
            
        }else{
        return  redirect('parkadmin/parking');
        }
         
        
    }

    public function delete(Request $request,$id){
        $model=parking::find($id);
        $model->delete();
        $request->session()->flash('message','parking deleted');
        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return   redirect('superadmin/parking');
            
        }else{
        return  redirect('parkadmin/parking');
        }
        
    }

     public function slotview(Request $request,$id){
        return 'slotview';
    }
    
    public function pending_request(Request $request){

        $result['pending']=DB::table('parkings')->where(['status'=>'pending'])->get();
				 
        return view('superadmin.pendingRequest',$result);
		
    }
     public function approve_request(Request $request){

        $result['pending']=DB::table('parkings')->where(['status'=>'approve'])->get();
				 
        return view('superadmin.ApproveRequest',$result);
		
    }
   
     public function approved_parking(Request $request,$id)
    {
        $result= DB::table('parkings')
                    ->where(['id'=>$id])
                    ->update(['status'=>'approve']);

                    return redirect('superadmin/approve_request');
                  
                    }
    
}
