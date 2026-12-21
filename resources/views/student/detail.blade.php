@extends('layouts.app')

@section('title', 'Student Detail')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Student Detail</h1>

        <div class="flex flex-col sm:flex-row gap-3">
            <a
                href="{{ route('students.edit', $student) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Edit
            </a>
            <a
                href="{{ route('students.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Students
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->id }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->name }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?? '—' }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->age ?? '—' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="mt-1 text-base font-medium text-gray-900 leading-relaxed">{{ $student->address ?? '—' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
