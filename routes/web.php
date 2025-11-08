<?php
use App\Http\Controllers\ParkadminController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\vehicleController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\PaymentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
/* registration routes */
Route::get('parkadmin/register',[ParkadminController::class,'registration']);
Route::post('parkadmin/addcust',[ParkadminController::class,'registration_update']);
/* login routes */

Route::get('parkadmin',[ParkadminController::class,'index']);
Route::post('parkadmin/auth',[ParkadminController::class,'auth'])->name('parkadmin.auth');
/* forgot password routes */
Route::post('forgot_password',[ParkadminController::class,'forgot_password']);
Route::get('forgot_password_change/{id}',[ParkadminController::class,'forgot_password_change']);
Route::get('forgot_password_change_process',[ParkadminController::class,'forgot_password_change_process']);//->name('parkadmin.pass');
/* middleware for parking area admin */
Route::group(['middleware'=>'parkadmin_auth'],function(){

    Route::get('parkadmin/dashboard',[ParkadminController::class,'dashboard']);
    
    Route::get('parkadmin/userprofile',[ParkadminController::class,'userprofile']);
    Route::get('parkadmin/manage_profile/{id}',[ParkadminController::class,'userprofileupdate']);
     Route::post('parkadmin/manage_profile_process',[ParkadminController::class,'manage_profile_process'])->name('parking.manage_profile_process');

     Route::get('parkadmin/parking',[ParkingController::class,'index']);
    Route::get('parkadmin/parking/manage_parking',[ParkingController::class,'manage_parking']);
    Route::get('parkadmin/parking/manage_parking/{id}',[ParkingController::class,'manage_parking']);
    Route::post('parkadmin/parking/manage_parking_process',[ParkingController::class,'manage_parking_process'])->name('parking.manage_parking_process');
    Route::get('parkadmin/parking/delete/{id}',[ParkingController::class,'delete']);
    Route::get('parkadmin/parking/search',[ParkingController::class,'index']);
    
    Route::get('parkadmin/viewslots/{id}',[SlotController::class,'index']);
     Route::get('parkadmin/booking_Request',[BookingController::class,'viewbooking']);
     Route::get('parkadmin/approvebooking/{id}',[BookingController::class,'approvebooking']);
     
    Route::get('parkadmin/staff',[StaffController::class,'index']);
    Route::get('parkadmin/staff/manage_staff',[StaffController::class,'manage_staff']);
    Route::get('parkadmin/staff/manage_staff/{id}',[StaffController::class,'manage_staff']);
    Route::post('parkadmin/staff/manage_staff_process',[StaffController::class,'manage_staff_process'])->name('staff.manage_staff_process');
    Route::get('parkadmin/staff/delete/{id}',[StaffController::class,'delete']);
     Route::get('parkadmin/staff/search',[StaffController::class,'index']);

    Route::get('parkadmin/vehiclecategory',[categoryController::class,'index']);
    Route::get('parkadmin/category/manage_category',[categoryController::class,'manage_category']);
    Route::get('parkadmin/category/manage_category/{id}',[categoryController::class,'manage_category']);
    Route::post('parkadmin/category/manage_category_process',[categoryController::class,'manage_category_process'])->name('category.manage_category_process');

    Route::get('parkadmin/revenue_manangement',[PaymentController::class,'revenue_manangement']) ;
     Route::get('parkadmin/digital_receipt',[PaymentController::class,'digital_receipt']);
     Route::get('parkadmin/digital_receipt/{id}',[PaymentController::class,'digital_receipt']);
     Route::get('parkadmin/revenue_report',[PaymentController::class,'revenue_report']);
      Route::get('parkadmin/revenue_report/date/{date}/{id}',[PaymentController::class,'view_report']);
    

 

        Route::get('parkadmin/category/delete/{id}',[categoryController::class,'delete']);
    Route::get('parkadmin/logout', function () {
        session()->forget('ADMIN_LOGIN');
        session()->forget('ADMIN_ID');
       session()->flash('error','Logout sucessfully');
        return redirect('/');
    });
});
Route::get('customer',[CustomerController::class,'index']);
Route::post('customer/auth',[CustomerController::class,'auth'])->name('customer.auth');
Route::get('customer/register',[CustomerController::class,'registration']);
Route::post('customer/addcust',[CustomerController::class,'registration_update']);
Route::group(['middleware'=>'customer_auth'],function(){
    Route::get('customer/dashboard',[CustomerController::class,'dashboard']);
   
    Route::get('customer/userprofile',[CustomerController::class,'userprofile']);
    Route::get('customer/manage_profile/{id}',[CustomerController::class,'userprofileupdate']);
     Route::post('customer/manage_profile_process',[CustomerController::class,'manage_profile_process'])->name('manage_profile_process');

     Route::get('customer/parking',[ParkingController::class,'index']);

    Route::get('customer/viewslots/{id}',[SlotController::class,'index']);
      Route::get('customer/bookslots/{id}',[SlotController::class,'bookslot']);
     Route::get('customer/view_booking',[BookingController::class,'index']);
     Route::get('customer/notification',[SlotController::class,'notification']);
      
     Route::get('customer/exitslots/{id}',[SlotController::class,'exitvehicle']);
    Route::get('customer/digital_receipt',[PaymentController::class,'index']);
    Route::get('customer/receipt/{id}',[PaymentController::class,'digital_receipt']);

    
     Route::get('customer/vehicle',[vehicleController::class,'index']);
    Route::get('customer/vehicle/manage_vehicle',[vehicleController::class,'manage_vehicle']);
    Route::get('customer/vehicle/manage_vehicle/{id}',[vehicleController::class,'manage_vehicle']);
    Route::post('customer/vehicle/manage_vehicle_process',[vehicleController::class,'manage_vehicle_process'])->name('vehicle.manage_vehicle_process');
        Route::get('customer/vehicle/delete/{id}',[vehicleController::class,'delete']);
    Route::get('customer/logout', function () {
        session()->forget('Customer_LOGIN');
        session()->forget('Customer_ID');
       session()->flash('error','Logout sucessfully');
        return redirect('/');
    });
});
Route::get('superadmin',[SuperadminController::class,'index']);
Route::post('superadmin/auth',[SuperadminController::class,'auth'])->name('superadmin.auth');


Route::group(['middleware'=>'superadmin_auth'],function(){
    Route::get('superadmin/dashboard',[SuperadminController::class,'dashboard']);

     Route::get('superadmin/parking_area_admin',[ParkadminController::class,'viewpakadmin']);
     Route::get('superadmin/delete/{id}',[ParkadminController::class,'delete']);
     Route::get('superadmin/manage_parkadmin/{id}',[ParkadminController::class,'userprofileupdate']);
     Route::post('superadmin/manage_profile_process',[ParkadminController::class,'manage_profile_process'])->name('manage_parkadmin');

    Route::get('superadmin/viewusers',[CustomerController::class,'admin_view_users']);
    Route::get('superadmin/user/delete/{id}',[CustomerController::class,'delete']);
    Route::get('superadmin/user/manage_user/{id}',[ CustomerController::class,'userprofileupdate']);
     Route::post('superadmin/manage_user',[CustomerController::class,'manage_profile_process'])->name('manage_user');

     
      Route::get('superadmin/staff',[StaffController::class,'admin_view_staff']);
      Route::get('superadmin/staff/manage_staff/{id}',[StaffController::class,'manage_staff']);
       Route::get('superadmin/staff/delete/{id}',[StaffController::class,'delete']);
       Route::get('superadmin/staff/manage_staff',[StaffController::class,'manage_staff']);
       Route::post('superadmin/staff/manage_staff_process',[StaffController::class,'manage_staff_process'])->name('staff.manage_staff');

Route::get('superadmin/parking',[ParkingController::class,'index']);
     Route::get('superadmin/parking/view/{id}',[ParkingController::class,'slotview']);
     Route::get('superadmin/viewslots/{id}',[SlotController::class,'index']);
      Route::get('superadmin/bookslots/{id}',[SlotController::class,'bookslot']);
      
    Route::get('superadmin/parking/manage_parking',[ParkingController::class,'manage_parking']);
    Route::get('superadmin/parking/manage_parking/{id}',[ParkingController::class,'manage_parking']);
    Route::post('superadmin/parking/manage_parking_process',[ParkingController::class,'manage_parking_process'])->name('parking.manage_parking');
    Route::get('superadmin/parking/delete/{id}',[ParkingController::class,'delete']);
    Route::get('superadmin/parking/search',[ParkingController::class,'index']);

     Route::get('superadmin/revenue_report',[PaymentController::class,'revenue_report']);
      Route::get('superadmin/revenue_report/date/{date}/{id}',[PaymentController::class,'view_report']);
    
   Route::get('superadmin/pending_request',[ParkingController::class,'pending_request']);
   Route::get('superadmin/approve_request',[ParkingController::class,'approve_request']);
    Route::get('superadmin/approve/{id}',[ParkingController::class,'approved_parking']);
      Route::get('superadmin/logout', function () {
        session()->forget('SUPER_ADMIN_LOGIN');
        session()->forget('SUPER_ADMIN_ID');
       session()->flash('error','Logout sucessfully');
        return redirect('/');
    });
});
