<?php

namespace App\Http\Controllers;

use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class PaymentController extends Controller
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
		 $result['payment']=payment::where(['customer'=>$result['name']])->get();
        return view('customer/payment',$result);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function revenue_manangement(Request $request)
    {
        $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
				  $result['name']=$arr['0']->name;
 
 $result['payment']=payment::where(['parking_owner'=>$result['name']])->get();
      
  
       return view('parkadmin/payment',$result);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function digital_receipt(Request $request,$id="")
    {
        if($id>0){
            $arr=payment::where(['id'=>$id])->get(); 
              
            $result['customer']=$arr['0']->customer;
            $result['vehicle']=$arr['0']->vehicle;
            $result['parking_name']=$arr['0']->parking_name;
			 $result['date_in']=$arr['0']->date_in;
			  $result['date_out']=$arr['0']->date_out;
               $result['duration']=$arr['0']->duration;
			  $result['amount']=$arr['0']->amount;
            $result['id']=$arr['0']->id;
            if($request->session()->has('Customer_LOGIN')){
	 
			 return view('customer/view_receipt',$result);
            
        }else{
             return view('parkadmin/view_receipt',$result);
        }
        }else{
       $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
				  $result['name']=$arr['0']->name;
 
 $result['payment']=payment::where(['parking_owner'=>$result['name']])->get();
      
  
       return view('parkadmin/digital_receipt',$result);
       }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\payment  $payment
     * @return \Illuminate\Http\Response
     */
     public function revenue_report(Request $request)
    {
       if($request->session()->has('SUPER_ADMIN_LOGIN')){
		$result['parking']=DB::table('parkings')->get();
			 return view('superadmin/revenue_report',$result);
            
        }else{

         
       $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
				  $result['name']=$arr['0']->name;
 
 $result['parking']=DB::table('parkings')->where(['owner_name'=>$result['name']])->get();
      
  
       return view('parkadmin/revenue_report',$result);
        }   
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\payment  $payment
     * @return \Illuminate\Http\Response
     */
     public function view_report(Request $request,$date,$id)
    {
        $arr=DB::table('parkings')->where(['id'=>$id])->get();
				  $result['parking_name']=$arr['0']->parking_name;
            
        if($date==0){

        $arr=DB::table('parkings')->where(['id'=>$id])->get();
				  $result['parking_name']=$arr['0']->parking_name;
            
$result['totalamount']=0;
$result['duration']= payment::select("*")->whereBetween('created_at',[Carbon::now()->subDay()->toDateTimeString(), Carbon::now()->toDateTimeString()])
                    ->where(['parking_name'=>$result['parking_name']])->get();
    $result['date']=1;
 foreach($result['duration'] as $list){
        $list->parking_name;
            $list->amount;
   $result['totalamount']+=$list->amount;
 }
            if($request->session()->has('SUPER_ADMIN_LOGIN')){
	 
			 return view('superadmin/view_report_revenue',$result);
            
        }else{
   
       return view('parkadmin/view_report_revenue',$result);
       }
        }elseif($date==1){
         $arr=DB::table('parkings')->where(['id'=>$id])->get();
				  $result['parking_name']=$arr['0']->parking_name;
            
$result['totalamount']=0;
$result['duration']= payment::select("*")->whereBetween('created_at',[Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where(['parking_name'=>$result['parking_name']])->get();
    $result['date']=1;
 foreach($result['duration'] as $list){
        $list->parking_name;
            $list->amount;
   $result['totalamount']+=$list->amount;
   } if($request->session()->has('SUPER_ADMIN_LOGIN')){
	 
			 return view('superadmin/view_report_revenue',$result);
            
        }else{
   
       return view('parkadmin/view_report_revenue',$result);
       }}elseif($date==2){
          $result['totalamount']=0;

     $arr=DB::table('parkings')->where(['id'=>$id])->get();
				  $result['parking_name']=$arr['0']->parking_name;
            
 $result['duration']= payment::select('*')->where(['parking_name'=>$result['parking_name']])
            ->whereMonth('created_at', Carbon::now()->month)
          ->get();
            
   $result['date']=2;
   foreach($result['duration'] as $list){
        $list->parking_name;
            $list->amount;
   $result['totalamount']+=$list->amount;
   }
   if($request->session()->has('SUPER_ADMIN_LOGIN')){
	 
			 return view('superadmin/view_report_revenue',$result);
            
        }else{
   
       return view('parkadmin/view_report_revenue',$result);
       }
       }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function destroy(payment $payment)
    {
        //repor
    }
}
