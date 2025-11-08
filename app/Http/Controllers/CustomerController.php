<?php

namespace App\Http\Controllers;
use App\Models\customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
     public function index()
    {
        return view('customer.login');
    }

    public function auth(Request $request)
    {
        $email=$request->post('email');
        $password=$request->post('password');

        $result=customer::where(['email'=>$email,'password'=>$password])->get();
        if(isset($result['0']->id)){
            $request->session()->put('Customer_LOGIN',true);
            $request->session()->put('Customer_ID',$result['0']->id);
            return redirect('customer/dashboard');
        }else{
            $request->session()->flash('error','Please enter valid login details');
            return redirect('customer');
        }
}
 public function dashboard()
    {
        return view('customer.dashboard');
    }
    public function userprofile(Request $request)
    {
        $result['profile']=customer::where(['id'=>$request->session()->get('Customer_ID')])->get();
        return view('customer/userprofile',$result);
    }
    public function userprofileupdate(Request $request,$id='')
    {
        if($id>0){
            $arr=customer::where(['id'=>$id])->get(); 

            $result['name']=$arr['0']->name;
            $result['email']=$arr['0']->email;
            $result['password']=$arr['0']->password;
			 $result['address']=$arr['0']->address;
			  $result['phone']=$arr['0']->phone;
            $result['id']=$arr['0']->id;
        }

        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return view('superadmin/manage_profile',$result);
            
        }else{
        return view('customer/manage_profile',$result);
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
            $model=customer::find($request->post('id'));
            $msg="profile updated";
        }else{
            $model=new customer();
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
			 return  redirect('superadmin/viewusers');
            
        }else{
        return redirect('customer/userprofile');
        }

         
        
    }
	public function registration(Request $request)
    {
		return view('customer/registration');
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
            $model=customer::find($request->post('id'));
            $msg="Already exist";
        }else{
            $model=new customer();
            $msg="Profile updated";
        }
        $model->name=$request->post('name');
        $model->email=$request->post('email');
        $model->password=$request->post('password');
		$model->address=$request->post('address');
		$model->phone=$request->post('phone');
        $model->save();
        $request->session()->flash('message',$msg);
        return view('customer/login');
        
    }
    

    public function admin_view_users(Request $request)
    {
        $result['admin_view_users']=customer::all();
        return view('superadmin/admin_view_users',$result);
    }
    public function delete(Request $request,$id){
        $model=customer::find($id);
        $model->delete();
        $request->session()->flash('message','staff deleted');

        if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return redirect('superadmin/staff');
            
        }else{
        return redirect('parkadmin/staff');
        }
    }
}
