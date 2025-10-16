<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use Illuminate\Http\Request;

class BranchesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $branches = Branches::all(); 
    return view('admin.branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.branches.create');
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
            'description' => 'nullable|string',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string|max:50',
            'location'    => 'nullable|string|max:255',
            'map'         => 'nullable|string',
         ]);
         Branches::create($validated);
         return redirect()->route('branches.index')->with('success', 'Branch created successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Branches $branch)
    {
      return view('admin.branches.show',compact('branch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branches $branch)
    {
        return view('admin.branches.edit',compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branches $branch)
    {
      
         $validated = $request->validate([
            'order'       => 'nullable|integer',
            'status'      => 'required|in:active,inactive',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string|max:50',
            'location'    => 'nullable|string|max:255',
            'map'         => 'nullable|string',
         ]);
         $branch->update($validated);
         return redirect()->route('branches.index')->with('success', 'Branch updated successfully!');
 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Branches $branch)
    {
        $branch->delete();
         return redirect()->route('branches.index')->with('success', 'Branch delete successfully!');
    }
}
