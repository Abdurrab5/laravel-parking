<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
   $arr=DB::table('customers')->where(['id'=>$request->session()->get('Customer_ID')])->get();
				$result['name']=$arr['0']->name;
    $result['vehicledata']=vehicle::where(['OwnerName'=>$result['name']])->get();;

        return view('customer/vehicle',$result);
		
    }
    public function manage_vehicle(Request $request,$id='')
    {
         $resul['vehicledata']=category::all();
        if($id>0){
            $arr=vehicle::where(['id'=>$id])->get(); 

            $result['VehicleCategory']=$arr['0']->VehicleCategory;
            $result['VehicleCompanyname']=$arr['0']->VehicleCompanyname;
            $result['RegistrationNumber']=$arr['0']->RegistrationNumber;
            $result['OwnerName']=$arr['0']->OwnerName;
            $result['OwnerContactNumber']=$arr['0']->OwnerContactNumber;
            $result['id']=$arr['0']->id;
        }else{
           $result['VehicleCategory']='';
            $result['VehicleCompanyname']='';
            $result['RegistrationNumber']='';
            $result['OwnerName']='';
            $result['OwnerContactNumber']='';
             $result['id']='';
            
        }
        $result['categorydata']=DB::table('categories')->get();
        $result['customer']=DB::table('customers')->where(['id'=>$request->session()->get('Customer_ID')])->get();
				
        return view('customer/manage_vehicle',$result);
    }

    
     public function manage_vehicle_process(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            'VehicleCategory'=>'required',
            'VehicleCompanyname'=>'required',
            'RegistrationNumber'=>'required',
            'OwnerName'=>'required',
            'OwnerContactNumber'=>'required',
             
             
              
        ]);

        if($request->post('id')>0){
            $model=vehicle::find($request->post('id'));
            $msg="vehicle updated";
        }else{
            $model=new vehicle();
            $msg="vehicle inserted";
        }
        $model->VehicleCategory=$request->post('VehicleCategory');
        $model->VehicleCompanyname=$request->post('VehicleCompanyname');
        $model->RegistrationNumber=$request->post('RegistrationNumber');
        $model->OwnerName=$request->post('OwnerName');
        $model->OwnerContactNumber=$request->post('OwnerContactNumber');
         $model->save();
        $request->session()->flash('message',$msg);
        return redirect('customer/vehicle');
        
    }

    public function delete(Request $request,$id){
        $model=vehicle::find($id);
        $model->delete();
        $request->session()->flash('message','vehicle deleted');
        return redirect('customer/vehicle');
    }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

     


