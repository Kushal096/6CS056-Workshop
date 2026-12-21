@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        @include('partials.errors')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $student->name) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $student->email) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
            <textarea
                id="address"
                name="address"
                rows="3"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >{{ old('address', $student->address) }}</textarea>
        </div>

        <div>
            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-3">
            <button
                type="submit"
                class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md cursor-pointer transition-colors"
            >
                Update Student
            </button>
            <a
                href="{{ route('students.show', $student) }}"
                class="w-full sm:w-auto text-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Detail
            </a>
            <a
                href="{{ route('students.index') }}"
                class="w-full sm:w-auto text-center bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-sm font-medium px-4 py-2 rounded-md transition-colors"
            >
                Back to Students
            </a>
        </div>
    </form>
</div>
@endsection
