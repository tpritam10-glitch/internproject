<?php

namespace App\Http\Controllers;

use App\Models\Countries;
use Illuminate\Http\Request;

class CountriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $countries = Countries::all(); 
            return view('admin.countries.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.countries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {    
         $validated = $request->validate([
            'order'       => 'nullable|integer',
            'status'      => 'required|in:active,inactive',
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image'       => 'nullable',
            'image_1'     => 'nullable',
          
         ]);
         Countries::create($validated);
         return redirect()->route('countries.index')->with('success', 'Country created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Countries $country)
    {
        return view('admin.countries.show',compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Countries $country)
    {
        return view('admin.countries.edit',compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Countries $country)
    {
        $validated = $request->validate([
            'order'       => 'nullable|integer',
            'status'      => 'required|in:active,inactive',
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image'       => 'nullable',
            'image_1'     => 'nullable',
         ]);

         $country->update($validated);
         return redirect()->route('countries.index')->with('success', 'Countries updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Countries $country)
    {
        $country->delete();
        return redirect()->route('countries.index')->with('success', 'Countries deleted successfully!');
    }
}
