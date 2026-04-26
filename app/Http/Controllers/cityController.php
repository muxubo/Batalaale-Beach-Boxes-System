<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
  
    public function AllCities()
    {
        $cities = City::latest()->get();
        return view('city.all_cities', compact('cities'));
    }

    // Store new city
    public function storeCity(Request $request)
    {
        // Validate input
        $request->validate([
            'city_name' => 'required|string|max:255',
        ]);

        // Check for duplicate
        $existingData = City::where('city_name', $request->city_name)->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'This city "' . $request->city_name . '" already exists. Please try a new one.',
                'alert-type' => 'error'
            ]);
        }

        // Create city
        City::create([
            'city_name' => $request->city_name,
        ]);

        return redirect()->back()->with([
            'message' => 'City "' . $request->city_name . '" successfully added.',
            'alert-type' => 'success'
        ]);
    }

    
    public function updateCity(Request $request, $id)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
        ]);

        $city = City::findOrFail($id);

        // Check for duplicate name excluding current city
        $existingData = City::where('city_name', $request->city_name)
                                ->where('id', '!=', $city->id)
                                ->first();
        if ($existingData) {
            return redirect()->back()->with([
                'message' => 'City "' . $request->city_name . '" already exists. Please choose another name.',
                'alert-type' => 'error'
            ]);
        }

        // Update city
        $city->update([
            'city_name' => $request->city_name
        ]);

        return redirect()->back()->with([
            'message' => 'City "' . $request->city_name . '" successfully updated.',
            'alert-type' => 'success'
        ]);
    }

    // Delete city
    public function deleteCity($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->back()->with([
            'message' => 'City successfully deleted.',
            'alert-type' => 'success'
        ]);
    }
}