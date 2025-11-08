<?php

namespace App\Http\Controllers;

use App\Models\staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class StaffController extends Controller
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
           $result['data']=staff::where(['parking_name' => $search])->get();
        }else{
    $result['data']=staff::all();
        }
        return view('parkadmin/staff',$result);
        
    } 
     public function manage_staff(Request $request,$id='')
    {
        if($id>0){
            $arr=staff::where(['id'=>$id])->get(); 

            $result['name']=$arr['0']->name;
            $result['email']=$arr['0']->email;
            $result['role']=$arr['0']->role;
            $result['phone']=$arr['0']->phone;
            $result['gender']=$arr['0']->gender;
            $result['adress']=$arr['0']->adress;
            $result['parking_name']=$arr['0']->parking_name;
            $result['id']=$arr['0']->id;
        }else{
             $result['name']='';
            $result['email']='';
            $result['role']='';
            $result['phone']='';
            $result['gender']='';
            $result['adress']='';
            $result['parking_name']='';
            $result['id']='';
            
        }
        $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
         $result['name']=$arr['0']->name;
        $result['parking_name']=DB::table('parkings')->where(['owner_name'=> $result['name']])->get();
				 

   if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return view('superadmin/manage_staff',$result);
            
        }else{
       return view('parkadmin/manage_staff',$result);
        }
        
    }

    
     public function manage_staff_process(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            
            'name'=>'required',
            'email'=>'required',
            'role'=>'required',
            'phone'=>'required',
             'gender'=>'required',
            'adress'=>'required',
             'parking_name'=>'required', 
        ]);

        if($request->post('id')>0){
            $model=staff::find($request->post('id'));
            $msg="Staff updated";
        }else{
            $model=new staff();
            $msg="staff inserted";
        }
        $model->name=$request->post('name');
        $model->email=$request->post('email');
        $model->role=$request->post('role');
        $model->phone=$request->post('phone');
        $model->gender=$request->post('gender');
        $model->adress=$request->post('adress');
        $model->parking_name=$request->post('parking_name');
        $model->save();
        $request->session()->flash('message',$msg);

       if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return redirect('superadmin/staff');
            
        }else{
        return redirect('parkadmin/staff');
        }
        
    }

    public function delete(Request $request,$id){
        $model=staff::find($id);
        $model->delete();
        $request->session()->flash('message','staff deleted');

        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return redirect('superadmin/staff');
            
        }else{
        return redirect('parkadmin/staff');
        }
    }
    
    public function admin_view_staff(Request $request)
    {
    $result['data']=staff::all();
        
        return view('superadmin/staff',$result);
        
    } 
}
