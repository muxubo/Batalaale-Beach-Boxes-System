<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\check;

class checkController extends Controller
{
  
    public function Allcheck()
    {
        $check = check::latest()->get();
        return view('check.all_check', compact('check'));
    }

    // Store new check
    public function storecheck(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Check for duplicate
        $existingData = check::where('name', $request->name)->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'This check "' . $request->name . '" already exists. Please try a new one.',
                'alert-type' => 'error'
            ]);
        }

        // Create check
        check::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with([
            'message' => 'check "' . $request->name . '" successfully added.',
            'alert-type' => 'success'
        ]);
    }

    
    public function updatecheck(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $check = check::findOrFail($id);

        // Check for duplicate name excluding current check
        $existingData = check::where('name', $request->name)
                                ->where('id', '!=', $check->id)
                                ->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'check "' . $request->name . '" already exists. Please choose another name.',
                'alert-type' => 'error'
            ]);
        }

        // Update check
        $status->update([
            'name' => $request->name
        ]);

        return redirect()->back()->with([
            'message' => 'check "' . $request->name . '" successfully updated.',
            'alert-type' => 'success'
        ]);
    }

    // Delete check
    public function deleteCheck($id)
    {
        $check = check::findOrFail($id);
        $check->delete();

        return redirect()->back()->with([
            'message' => 'check successfully deleted.',
            'alert-type' => 'success'
        ]);
    }
}