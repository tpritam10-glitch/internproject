<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
        // Show all courses
    public function index()
    {
        $courses = Courses::all();
        return view('admin.courses.index', compact('courses'));
    }

    // Show create form
    public function create()
    {
        return view('admin.courses.create');
    }

    // Store new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required',
            'status' => 'required',
            'title' => 'required',
            'slug' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'image' => 'required'
        ]);

        Courses::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $course = Courses::findOrFail($id);
        return view('admin.courses.edit', compact('course'));
    }

    // Update existing course
    public function update(Request $request, $id)
    {
        $course = Courses::findOrFail($id);

        $validated = $request->validate([
            'order' => 'required',
            'status' => 'required',
            'title' => 'required',
            'slug' => 'required',
            'short_description' => 'required',
            'description' => 'required'
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    // Delete a course
    public function destroy($id)
    {
        $course = Courses::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
   
