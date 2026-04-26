<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisitorForm; // 

class VisitorFormController extends Controller
{
    // 1️⃣ Show the visitorForm
    public function create()
    {
        return view('all_visitorForm'); // Blade-ka foomka
    }

    // 2️⃣ Store form data in database
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'phone' => 'required|numeric',
            'city' => 'required|string',
            'email' => 'required|email',
        ]);

        // Save to database
        VisitorForm::create($request->all());

        // Redirect with success message
        return redirect()->route('form.list')->with('success', 'Macluumaadku waa la kaydiyay!');
    }

    // 3️⃣ Show all submitted VisitorForm
    public function index()
    {
        $visitorForm = VisitorForm::all(); // Get all records
        return view('form_list', compact('visitorForm'));
    }
}
