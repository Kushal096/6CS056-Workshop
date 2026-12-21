@extends('layouts.app')

@section('title', 'Course Detail')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Detail</h1>

        <div class="flex flex-col sm:flex-row gap-3">
            <a
                href="{{ route('courses.edit', $course) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Edit
            </a>
            <a
                href="{{ route('courses.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Courses
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->id }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->name }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->fee }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Active</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 text-base font-medium text-gray-900 leading-relaxed">{{ $course->description }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
