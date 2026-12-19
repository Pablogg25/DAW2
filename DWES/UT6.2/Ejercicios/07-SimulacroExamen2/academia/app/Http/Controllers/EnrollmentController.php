<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $enrollments = Enrollment::orderByDesc('enrolled_at')->get();

        return view('enrollments.index', compact('enrollments'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        Enrollment::create([
            'course_referencia' => $course->referencia,
            'student_name' => $data['student_name'],
            'enrolled_at' => now(),
        ]);

        return redirect()
            ->route('courses.index')
            ->with('message', 'Matricula registrada correctamente');
    }
}
