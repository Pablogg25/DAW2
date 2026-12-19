<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::orderBy('title')->get();

        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topics = Topic::orderBy('name')->get();

        return view('courses.create', compact('topics'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'topics' => ['nullable', 'array']
        ]);

        $course = Course::create([
            'title' => $data['title'],
            'price' => $data['price'],
        ]);

        $course->topics()->sync($data['topics' ?? []]);

        return redirect()
            ->route('courses.index')
            ->with('message', 'Curso creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $topics = Topic::orderBy('name')->get();

        return view('courses.edit', compact('course', 'topics'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'topics' => ['nullable', 'array']
        ]);

        $course->update([
            'title' => $data['title'],
            'price' => $data['price'],
        ]);

        $course->topics()->sync($data['topics' ?? []]);

        return redirect()
            ->route('courses.index')
            ->with('message', 'Curso actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('message', 'Curso eliminado correctamente');
    }
}
