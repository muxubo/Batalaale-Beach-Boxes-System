<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Boxes2;
class boxesController extends Controller
{
   
      public function Allboxes(){

        $boxes = Boxes2::latest()->get();
        return view('boxes.all_boxes',compact('boxes'));

    } // End Method 

    public function storeBoxes(Request $request){

        $existingData = Boxes2::where('name', $request->name)->first();
 
     if ($existingData) {
         
         $notification = array(
             'message' => 'This Boxes '.$request->name.' Already Exist, Please try new one.',
             'alert-type' => 'error'
         );
 
         return redirect()->back()->with($notification);
     }

        $data = Boxes2::create([
            'name' => $request->name,
            

        ]);

        $notification = array(
            'message' => 'Waad ku guulaysatay Diiwaangelinta Boxes-kan',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method 


        public function updateBoxes(Request $request,$id){

        $boxes= Boxes2::find($id);

      
        $existingData = Boxes2::where('name', $request->name)->where('id', '!=', $boxes->id)->first();

    if ($existingData) {
       
        $notification = array(
           'message' => 'Boxes-kan '.$request->name.' hore ayaa loo diiwaaneliyey fadlan iska hubi.',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);
    }else{

        $data = $request->all();
        $data['name'] = $data['name'];

        $boxes->update($data);
        $notification = array(
            'message' => 'Waad ku guulaysatay wax ka bedelida xogtan',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
        
        

    }

        
    }// End Method



    public function deleteBoxes($id){

        Boxes2::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Waad ku guulaysatay tirtirida xogtan',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method 
    
}



