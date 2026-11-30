@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        @include('partials.errors')

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}">
        </div>

        <br>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <br>

        <div>
            <label for="duration">Duration (weeks)</label>
            <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course->duration) }}">
        </div>

        <br>

        <div>
            <label for="fee">Fee</label>
            <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course->fee) }}">
        </div>

        <br>

        <div>
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty">
                <option value="">Select difficulty</option>
                <option value="Easy" @selected(old('difficulty', $course->difficulty) === 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty', $course->difficulty) === 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty', $course->difficulty) === 'Hard')>Hard</option>
            </select>
        </div>

        <br>

        <div>
            <label for="is_active">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
                Active
            </label>
        </div>

        <br>

        <button type="submit">Update Course</button>
    </form>

    <br>

    <a href="{{ route('courses.show', $course) }}">Back to Detail</a>
    |
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection
