<?php

namespace App\Http\Controllers;

use App\Models\slot;
use App\Models\payment;
use App\Models\booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SlotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request,$id)
    {
         $arr=DB::table('parkings')->where(['id'=>$id])->get();
				$result['parking_name']=$arr['0']->parking_name;
        $result['viewslots']=slot::where(['parking_name'=>$result['parking_name']])->get();
       
         if($request->session()->has('SUPER_ADMIN_LOGIN')){
			 return  view('superadmin/viewslots',$result);
            
        }elseif($request->session()->has('ADMIN_LOGIN')){
        return view('parkadmin/viewslots',$result);
        }else{
        return view('customer/viewslots',$result);
        }
        
         
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function bookslot(Request $request,$id)
    {
       $arr= DB::table('slots')->where(['id'=>$id])->get();
         $result['status']=$arr['0']->status;
         $result['parking_name']=$arr['0']->parking_name;
          $result['slot_no']=$arr['0']->slot_no;
       $arr=DB::table('parkings')->where(['parking_name'=>$result['parking_name']])->get();
	$result['owner_name']=$arr['0']->owner_name;
       
       $arr=DB::table('customers')->where(['id'=>$request->session()->get('Customer_ID')])->get();
				$result['name']=$arr['0']->name;

       $arr=DB::table('vehicles')->where(['OwnerName'=>$result['name']])->get();
				$result['RegistrationNumber']=$arr['0']->RegistrationNumber;

                $cust=$result['name'];
              $reg=$result['RegistrationNumber'];
              $park=$result['parking_name'];
              $slot=$result['slot_no'];
             $owner= $result['owner_name'];
         if( $result['status']==0){
             $result= DB::table('slots')
                    ->where(['id'=>$id])
               ->update(['status'=>'1']);
                $model=new booking();
        $model->customer=$cust;
        $model->vehicle_no=$reg;
        $model->parking_name=$park;
        $model->owner_name= $owner;
         $model->slot_id=$id;
		$model->slot_no=$slot;
		$model->date_in=date('Y-m-d H:i:s');
        $model->date_out="";
        $model->status="pending";
        $model->save();
         return redirect('customer/parking');
         }else{

         return redirect('customer/view_booking');

         }
        


              
         
                  }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exitvehicle(Request $request,$id)
    {
        $arr=DB::table('bookings')->where(['id'=>$id])->get();
				$result['slot_id']=$arr['0']->slot_id;
                $result['customer']=$arr['0']->customer;
                $result['vehicle_no']=$arr['0']->vehicle_no;
                $result['parking_name']=$arr['0']->parking_name;
                $result['owner_name']=$arr['0']->owner_name;
                $result['date_in']=$arr['0']->date_in;
                $result['date_out']=$arr['0']->date_out;


                 $datein=$result['date_in'];
                   $dateout=$result['date_out'];
                   $date1=date_create($datein);
                    $date2=date_create($dateout);
                  $diff=date_diff($date1,$date2);
                   $days=$diff->format("%a");


//  data from category
 $arr=DB::table('vehicles')->where(['RegistrationNumber'=>$result['vehicle_no']])->get();;
	$result['VehicleCategory']=$arr['0']->VehicleCategory;
    $amount=0;
    if($result['VehicleCategory']=='four wheel'){
        $amount=50;
    }elseif($result['VehicleCategory']=='two wheel'){
        $amount=20;
    }else{
        $amount=30;
}


                // for payment calculation

                $owner=$result['owner_name'];
                $customer=$result['customer'];
              $reg=$result['vehicle_no'];
              $park=$result['parking_name'];
              //update slot
               $slot=$result['slot_id'];
       $result= DB::table('bookings')
                    ->where(['id'=>$id])
                     ->where(['status'=>'approve'])
               ->update(['date_out'=>date('Y-m-d H:i:s')]);
               // changing color of slots
               $result= DB::table('slots')
                    ->where(['id'=>$slot])
               ->update(['status'=>'0']);
             //date calculation

                 
 if($days==0){
     $days=1;
     $totalamount= $amount *  $days;

 }else{
     $totalamount= $amount * $days;
 }
 
                     

                  // $totalamount= $amount * $days;
               

        $model=new payment();
        $model->customer=$customer;
        $model->vehicle=$reg;
        $model->parking_name=$park;
        $model->parking_owner=$owner;
        $model->date_in=$datein;
        $model->date_out=$dateout;
        $model->duration=$days;
         $model->amount=$totalamount;
        $model->save();

       return redirect('customer/view_booking');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\slot  $slot
     * @return \Illuminate\Http\Response
     */
     

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\slot  $slot
     * @return \Illuminate\Http\Response
     */
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\slot  $slot
     * @return \Illuminate\Http\Response
     */
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\slot  $slot
     * @return \Illuminate\Http\Response
     */
     
     public function notification(Request $request)
    {
         $arr=DB::table('customers')->where(['id'=>$request->session()->get('Customer_ID')])->get();
				$result['name']=$arr['0']->name;
            $result['booking']=booking::where(['customer'=>$result['name'],'status'=>'approve'])->get();
        return view('customer/notification',$result);   
    }
}
