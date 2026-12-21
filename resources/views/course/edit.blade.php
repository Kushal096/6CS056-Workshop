@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        @include('partials.errors')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $course->name) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >{{ old('description', $course->description) }}</textarea>
        </div>

        <div>
            <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (weeks)</label>
            <input
                type="number"
                id="duration"
                name="duration"
                min="1"
                value="{{ old('duration', $course->duration) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">Fee</label>
            <input
                type="number"
                id="fee"
                name="fee"
                step="0.01"
                min="0"
                value="{{ old('fee', $course->fee) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">Difficulty</label>
            <select
                id="difficulty"
                name="difficulty"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
                <option value="">Select difficulty</option>
                <option value="Easy" @selected(old('difficulty', $course->difficulty) === 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty', $course->difficulty) === 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty', $course->difficulty) === 'Hard')>Hard</option>
            </select>
        </div>

        <div>
            <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $course->is_active))
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500/20"
                >
                <span>Active</span>
            </label>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-3">
            <button
                type="submit"
                class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md cursor-pointer transition-colors"
            >
                Update Course
            </button>
            <a
                href="{{ route('courses.show', $course) }}"
                class="w-full sm:w-auto text-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Detail
            </a>
            <a
                href="{{ route('courses.index') }}"
                class="w-full sm:w-auto text-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Courses
            </a>
        </div>
    </form>
</div>
@endsection
