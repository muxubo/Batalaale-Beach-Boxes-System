<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitors;
use App\Models\City;
use App\Models\Boxes2;
use App\Models\Country;

class VisitorController extends Controller
{
        public function AllVisitors(){

        $visitors = Visitors::latest()->get();
        return view('visitors.all_visitors',compact('visitors'));

    } 


        public function registerVisitor(){

        $cities = City::latest()->get();
        $boxes = Boxes2::latest()->get();
        $countries = Country::latest()->get();
        
        return view('visitors.register',compact('cities','boxes','countries'));

    } // End Method 

     public function storeVisitor(Request $request)
    {
        
        Visitors::create([
            'name' => $request->name,
            'phone' => $request->phone,
             'email' => $request->email,
             'city_id' => $request->city_id,
              'box_id' => $request->box_id,
              'country_id' => $request->country_id,
            'date' => $request->date,
           'address_two_name' => $request->address_two_name,
           'address_two_phone' => $request->address_two_phone,
           'check_in_time' => $request->check_in_time,
           'status' => "IN",
           'description' => $request->description,
               
        ]);

        return redirect()->back()->with([
            'message' => 'Visitor "' . $request->name . '" successfully added.',
            'alert-type' => 'success'
        ]);
    }

    
    
    public function editVisitor($id){
       $cities = City::latest()->get();
        $boxes = Boxes2::latest()->get();
        $countries = Country::latest()->get();
        $visitor = Visitors::findOrFail($id);
        return view('visitors.edit',compact('cities','boxes','visitor','countries'));
    
    }// End Method 
    public function viewVisitor($id){
       $cities = City::latest()->get();
        $boxes = Boxes2::latest()->get();
        $countries = Country::latest()->get();
        $visitor = Visitors::findOrFail($id);
        return view('visitors.view',compact('cities','boxes','visitor','countries'));
    
    }// End Method 

    
public function updateVisitor(Request $request)
{
    $visitor_id = $request->id;

    $visitor = Visitors::findOrFail($visitor_id);
    $visitor->name = $request->name;
    $visitor->phone = $request->phone;
    $visitor->city_id = $request->city_id;
    $visitor->box_id = $request->box_id;
    $visitor->country_id = $request->country_id;
    $visitor->email = $request->email;
    $visitor->date = $request->date;
    $visitor->description = $request->description;
    $visitor->save();

    
    $notification = array(
        'message' => 'Visitor Updated Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.visitors')->with($notification);
}

}
