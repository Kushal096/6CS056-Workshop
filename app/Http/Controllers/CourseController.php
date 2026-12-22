<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->latest('id')->get()
            : $request->user()->courses()->latest()->latest('id')->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    /**
     * Search courses for the live search box.
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? $search : '';

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        $courses = $query
            ->latest()
            ->latest('id')
            ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']);

        return response()->json($courses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} updated successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
