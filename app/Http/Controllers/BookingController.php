<?php

namespace App\Http\Controllers;

use App\Models\booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BookingController extends Controller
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
			 
      $result['booking']=booking::where(['customer'=>$result['name']])->get();
        return view('customer/booking',$result);   
    }
    public function viewbooking(Request $request)
    {
         $arr=DB::table('parkadmins')->where(['id'=>$request->session()->get('ADMIN_ID')])->get();
				$result['name']=$arr['0']->name;
                $name=$result['name'];
			/* echo'<pre>';
             print_r($result['adminname']);
             die();
              $arr=DB::table('parkings')->where(['owner_name'=>$result['name']])->get();
	$result['parking_name']=$arr['0']->parking_name;
       */

           $result['booking']=booking::where(['owner_name'=>$name])->get();
      
       
       return view('parkadmin/booking',$result);   
    }
   public function approvebooking(Request $request,$id)
    {
         $result= DB::table('bookings')
                    ->where(['id'=>$id])
               ->update(['status'=>'approve']);
               return redirect('parkadmin/booking_Request');   
    } 
     
}
