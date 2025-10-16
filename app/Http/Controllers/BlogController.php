<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Nullable;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blogs.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
           
            'title'       => 'required|string|max:255',
            'short_description' => 'string',
            'description' => 'string',
            'image'       => 'nullable',
            'featured_image_1'=> 'nullable',
            'featured_image_2'=> 'nullable',
            'views'       => 'string',
            'order'       => 'integer',
            'status'      => 'required|in:active,inactive',
            'slug'  => 'required|string'
        ]);

        Blog::create($validated);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('admin.blogs.show',compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
         return view('admin.blogs.edit',compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
         $validated = $request->validate([
           
            'title'       => 'required|string|max:255',
            'short_description' => 'string',
            'description' => 'string',
            'image'       => 'nullable',
            'featured_image_1'=> 'nullable',
            'featured_image_2'=> 'nullable',
            'views'       => 'string',
            'order'       => 'integer',
            'status'      => 'required|in:active,inactive',
            'slug'  => 'required|string'
        ]);

        Blog::create($validated);

        return redirect()->route('blogs.index')->with('success', 'Blogs created successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
         return redirect()->route('blogs.index')->with('success', 'Blogs delete successfully!');
    }
}
