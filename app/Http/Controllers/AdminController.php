<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\doctorsRequst;

class AdminController extends Controller
{
    
public function index(){
    $doctors=Doctor::all();
    return view('admin.show_doctors',compact('doctors'));
}

    public function addview(){
        return view('admin.add_doctor');
    }
    public function restore($id){
        Doctor::withTrashed()->where('id',$id)->restore();
        return redirect()->back();

    }
    public function edit($id){
        $doctor=Doctor::findorfail($id);

        
        return view('admin.edit',compact('doctor'));
    }
       


        public function update(doctorsRequst $request,$id){
          /*   $validatedData = $request->validate([
               
                'image' => 'sometimes|image|max:5000',
            ]); */

            $doctor=Doctor::findorfail($id);
            $doctor->name=$request->name;
            $doctor->phone=$request->phone;
            $doctor->specialty=$request->speciality;
            $doctor->room=$request->room;
            $doctor->Preview_time=$request->Preview_time;
            if($request->hasFile('file')){
                $doctor->image=$request->file('file')->storeAs('',time().$request->file('file')->getClientOriginalName(),'public');
            }
            $doctor->save();
            return redirect()->route('show_doctors')->with('message','update Successfully') ;
            
        }
        public function showDeleteDoctors(){
            $doctors=Doctor::onlyTrashed()->get();
            return view('admin.show_delete_doctors',compact('doctors'));
        }
        
       
 
    public function upload(doctorsRequst $request){
      /*   $request->validate(['name'=>'required |max:50',
                            'phone'=>'required |regex:^[0-9]{10}$/|unique:doctors,phone']); */
        $doctor=new doctor;
        $image=$request->image;
        $imagename=time().'.'.$image->getClientoriginalExtension();
        $request->image->move('storage',$imagename);
        $doctor->image=$imagename;

        $doctor->name=$request->name;
        $doctor->phone=$request->phone;
        $doctor->room=$request->room;
        $doctor->Preview_time=$request->Preview_time;
        $doctor->specialty=$request->speciality;
        $doctor->save();
        return redirect()->back()->with('message','Doctor Added Successfully');

    }

    public function delete($id){
            Doctor::findOrFail($id)->delete();
            return redirect()->route('show_doctors')->with('message','delete Doctor') ;
    }

    public function forsDelete($id){
        Doctor::withTrashed()->where('id',$id)->forceDelete();
        return redirect()->back();
    }

}
