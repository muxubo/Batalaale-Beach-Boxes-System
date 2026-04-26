<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitors;
use App\Models\City;
use App\Models\Boxes2;
use App\Models\Country;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function reportView(){
        return view('reports.view');

    }


     public function visitorsReportPDF(Request $request){
   
        
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
    
        $report = Visitors::whereBetween('date', [$start_date, $end_date])->get();


        if ($report->isEmpty()) {
            
            $notification = array(
                'message' => 'No data  found for '.$start_date.' '.$end_date.'.',
                'alert-type' => 'warning'
            );
            return redirect()->back()->with($notification);
        }

         $pdf = Pdf::loadView('reports.visitors_pdf', compact('report','start_date','end_date'))->setPaper('a4','landscape');
        return $pdf->stream('visitors.pdf');
    
    }// End Method 


     public function citiesReportPDF(Request $request){
   
        
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
    
        $report = City::whereBetween('created_at', [$start_date, $end_date])->get();


        if ($report->isEmpty()) {
            
            $notification = array(
                'message' => 'No data  found for '.$start_date.' '.$end_date.'.',
                'alert-type' => 'warning'
            );
            return redirect()->back()->with($notification);
        }

         $pdf = Pdf::loadView('reports.city_pdf', compact('report','start_date','end_date'))->setPaper('a4','landscape');
        return $pdf->stream('city.pdf');

         }// End Method 


     public function boxeReportPDF(Request $request){
   
        
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
    
        $report = Boxes2::whereBetween('created_at', [$start_date, $end_date])->get();


        if ($report->isEmpty()) {
            
            $notification = array(
                'message' => 'No data  found for '.$start_date.' '.$end_date.'.',
                'alert-type' => 'warning'
            );
            return redirect()->back()->with($notification);
        }

         $pdf = Pdf::loadView('reports.boxe_pdf', compact('report','start_date','end_date'))->setPaper('a4','landscape');
        return $pdf->stream('boxe.pdf');
    
    }// End Method 
     public function countryReportPDF(Request $request){
   
        
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
    
        $report = Country::whereBetween('created_at', [$start_date, $end_date])->get();


        if ($report->isEmpty()) {
            
            $notification = array(
                'message' => 'No data  found for '.$start_date.' '.$end_date.'.',
                'alert-type' => 'warning'
            );
            return redirect()->back()->with($notification);
        }

         $pdf = Pdf::loadView('reports.country_pdf', compact('report','start_date','end_date'))->setPaper('a4','landscape');
        return $pdf->stream('country.pdf');
    



}
}