<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    // Show all countries
    public function Allcountries()
    {
        $countries = Country::latest()->get();
        return view('country.all_countries', compact('countries'));
    }

    // Store new country
    public function storecountries(Request $request)
    {
        // Validate input
        $request->validate([
            'country_name' => 'required|string|max:255',
        ]);

        // Check for duplicate
        $existingData = Country::where('country_name', $request->country_name)->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'This country "' . $request->country_name . '" already exists. Please try a new one.',
                'alert-type' => 'error'
            ]);
        }

        // Create country
        Country::create([
            'country_name' => $request->country_name,
        ]);

        return redirect()->back()->with([
            'message' => 'Country "' . $request->country_name . '" successfully added.',
            'alert-type' => 'success'
        ]);
    }

    // Update existing country
    public function updatecountries(Request $request, $id)
    {
        $request->validate([
            'country_name' => 'required|string|max:255',
        ]);

        $country = Country::findOrFail($id);

        // Check for duplicate name excluding current country
        $existingData = Country::where('country_name', $request->country_name)
                                ->where('id', '!=', $country->id)
                                ->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'Country "' . $request->country_name . '" already exists. Please choose another name.',
                'alert-type' => 'error'
            ]);
        }

        // Update country
        $country->update([
            'country_name' => $request->country_name
        ]);

        return redirect()->back()->with([
            'message' => 'Country "' . $request->country_name . '" successfully updated.',
            'alert-type' => 'success'
        ]);
    }

    // Delete country
    public function deletecountries($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        return redirect()->back()->with([
            'message' => 'Country successfully deleted.',
            'alert-type' => 'success'
        ]);
    }
}