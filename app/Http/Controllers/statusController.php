<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status;

class StatusController extends Controller
{
  
    public function Allstatus()
    {
        $status = Status::latest()->get();
        return view('status.all_status', compact('status'));
    }

    // Store new status
    public function storestatus(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Check for duplicate
        $existingData = Status::where('name', $request->name)->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'This status "' . $request->name . '" already exists. Please try a new one.',
                'alert-type' => 'error'
            ]);
        }

        // Create status
        Status::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with([
            'message' => 'status "' . $request->name . '" successfully added.',
            'alert-type' => 'success'
        ]);
    }

    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $status = Status::findOrFail($id);

        // Check for duplicate name excluding current status
        $existingData = status::where('name', $request->name)
                                ->where('id', '!=', $status->id)
                                ->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'status "' . $request->name . '" already exists. Please choose another name.',
                'alert-type' => 'error'
            ]);
        }

        // Update status
        $status->update([
            'name' => $request->name
        ]);

        return redirect()->back()->with([
            'message' => 'status "' . $request->name . '" successfully updated.',
            'alert-type' => 'success'
        ]);
    }

    // Delete status
    public function deleteCity($id)
    {
        $status = Status::findOrFail($id);
        $status->delete();

        return redirect()->back()->with([
            'message' => 'Status successfully deleted.',
            'alert-type' => 'success'
        ]);
    }
}