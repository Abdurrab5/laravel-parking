<?php

namespace App\Http\Controllers;
use App\Models\Parkadmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
 

class Parkadmincontroller extends Controller
{
     public function index()
    {
        return view('parkadmin.login');
    }

    public function auth(Request $request)
    {
        $email=$request->post('email');
        $password=$request->post('password');

        $result=Parkadmin::where(['email'=>$email,'password'=>$password])->get();
        if(isset($result['0']->id)){
            $request->session()->put('ADMIN_LOGIN',true);
            $request->session()->put('ADMIN_ID',$result['0']->id);
            return redirect('parkadmin/dashboard');
        }else{
            $request->session()->flash('error','Please enter valid login details');
            return redirect('parkadmin');
        }
        
    }
    
    public function forgot_password(Request $request)
    {
       
        $result=DB::table('parkadmins')  
            ->where(['email'=>$request->str_forgot_email])
            ->get(); 
     $rand_id=rand(111111111,999999999);
        if(isset($result[0])){

            DB::table('parkadmins')  
                ->where(['email'=>$request->str_forgot_email])
                ->update(['is_forgot_password'=>1,'rand_id'=>$rand_id]);

            $data=['name'=>$result[0]->name,'rand_id'=>$rand_id];
            $user['to']=$request->str_forgot_email;
            Mail::send('parkadmin/forgot_email',$data,function($messages) use ($user){
                $messages->to($user['to']);
                $messages->subject("Forgot Password");
            });
           
          
            return response()->json(['status'=>'success','msg'=>'Please check your email for password']); 
        }else{
            
            return response()->json(['status'=>'error','msg'=>'Email id not registered']); 
        }
    }


    public function forgot_password_change(Request $request,$id)
    {






   $result=DB::table('parkadmins')  
            ->where(['rand_id'=>$id])
            ->where(['is_forgot_password'=>1])
            ->get(); 

        if(isset($result[0])){
            $request->session()->put('FORGOT_PASSWORD_USER_ID',$result[0]->id);
        
            return view('parkadmin.forgot_password_change');
        }else{  
            
        return redirect('parkadmin');
        }
    }

    public function forgot_password_change_process(Request $request)
    {  
  
   DB::table('parkadmins')  
            ->where(['id'=>$request->session()->get('FORGOT_PASSWORD_USER_ID')])
            ->update(
                [
                    'is_forgot_password'=>0,
                    'password'=>$request->password,
                    'rand_id'=>''
                ]
            );
        return response()->json(['status'=>'success','msg'=>'Password changed']);     
           
         }
    public function dashboard()
    {
        return view('parkadmin.dashboard');
    }
     public function userprofile(Request $request)
    {
        $result['profile']=Parkadmin::where(['id'=>$request->session()->get('ADMIN_ID')])->get();
        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return view('superadmin/manage_parkadmin',$result);
            
        }else{
       return view('parkadmin/userprofile',$result);
        }
        return view('parkadmin/userprofile',$result);
    }
    public function userprofileupdate(Request $request,$id)
    {
        if($id>0){
            $arr=parkadmin::where(['id'=>$id])->get(); 

            $result['name']=$arr['0']->name;
            $result['email']=$arr['0']->email;
            $result['password']=$arr['0']->password;
            $result['address']=$arr['0']->address;
			  $result['phone']=$arr['0']->phone;
            $result['id']=$arr['0']->id;
        }
        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return view('superadmin/manage_parkadmin',$result);
            
        }else{
       return view('parkadmin/manage_profile',$result);
        }
        
    }
    public function manage_profile_process(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required',
             
              
        ]);

        if($request->post('id')>0){
            $model=parkadmin::find($request->post('id'));
            $msg="parking updated";
        }else{
            $model=new parkadmin();
            $msg="Profile updated";
        }
        $model->name=$request->post('name');
        $model->email=$request->post('email');
        $model->password=$request->post('password');
        $model->address=$request->post('address');
		$model->phone=$request->post('phone');
        $model->save();
        $request->session()->flash('message',$msg);
         if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return redirect('superadmin/parking_area_admin');
            
        }else{
      return redirect('parkadmin/userprofile');
        }
        return redirect('parkadmin/userprofile');
        
    }
    public function registration(Request $request)
    {
		return view('parkadmin/registration');
	}
	  public function registration_update(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required',
             
              
        ]);

        if($request->post('id')>0){
            $model=parkadmin::find($request->post('id'));
            $msg="Already exist";
        }else{
            $model=new parkadmin();
            $msg="Profile updated";
        }
        $model->name=$request->post('name');
        $model->email=$request->post('email');
        $model->password=$request->post('password');
		$model->address=$request->post('address');
		$model->phone=$request->post('phone');
        $model->is_forgot_password='0';
		$model->rand_id='0';
        $model->save();
        $request->session()->flash('message',$msg);
        return view('parkadmin/login');
        
    }
    
     public function viewpakadmin(Request $request)
    {
        $result['viewpakadmin']=Parkadmin::all();
        return view('superadmin/viewpakadmin',$result);
    }
    public function delete(Request $request,$id){
        $model=Parkadmin::find($id);
        $model->delete();
        $request->session()->flash('message','staff deleted');

        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return redirect('superadmin/parking_area_admin');
            
        }else{
        return redirect('parkadmin/parking_area_admin');
        }
        
    }
    
}
