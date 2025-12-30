<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::latest()->paginate(10);
        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        return view('admin.cities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required|unique:cities,city_name',
        ]);

        City::create(['city_name' => $request->city_name]);

        return redirect()->route('cities.index')->with('success', 'City created successfully!');
    }

    public function edit($id)
    {
        $city = City::findOrFail($id);
        return view('admin.cities.edit', compact('city'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'city_name' => 'required|unique:cities,city_name,' . $id . ',city_id',
        ]);

        $city = City::findOrFail($id);
        $city->update(['city_name' => $request->city_name]);

        return redirect()->route('cities.index')->with('success', 'City updated successfully!');
    }

    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('cities.index')->with('success', 'City deleted successfully!');
    }
}
