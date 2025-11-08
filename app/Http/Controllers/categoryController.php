<?php

namespace App\Http\Controllers;
use App\Models\category;

use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index(Request $request)
    {
       
       
        $result['categorydata']=category::all();

        return view('parkadmin/vehicle_category',$result);
		
    }
    public function manage_category(Request $request,$id='')
    {
        if($id>0){
            $arr=category::where(['id'=>$id])->get(); 

            $result['name']=$arr['0']->name;
            
            $result['id']=$arr['0']->id;
        }else{
            $result['name']='';
             $result['id']='';
            
        }
        return view('parkadmin/manage_category',$result);
    }

    
     public function manage_category_process(Request $request)
    {
        //return $request->post();
        
        $request->validate([
            'name'=>'required',
             
             
              
        ]);

        if($request->post('id')>0){
            $model=category::find($request->post('id'));
            $msg="category updated";
        }else{
            $model=new category();
            $msg="category inserted";
        }
        $model->name=$request->post('name');
         $model->save();
        $request->session()->flash('message',$msg);
        return redirect('parkadmin/vehiclecategory');
        
    }

    public function delete(Request $request,$id){
        $model=category::find($id);
        $model->delete();
        $request->session()->flash('message','category deleted');
        return redirect('parkadmin/vehiclecategory');
    }


}
