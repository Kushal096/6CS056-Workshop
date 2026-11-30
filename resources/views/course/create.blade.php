<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
</head>
<body>

    <h1>Create Course</h1>

    <form action="/courses" method="POST">
        @csrf

        @if ($errors->any())
            <div>
                <h3>Please fix the following errors:</h3>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <br>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label for="duration">Duration (weeks)</label>
            <input type="number" id="duration" name="duration" min="1" value="{{ old('duration') }}">
        </div>

        <br>

        <div>
            <label for="fee">Fee</label>
            <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee') }}">
        </div>

        <br>

        <div>
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty">
                <option value="">Select difficulty</option>
                <option value="Easy" @selected(old('difficulty') === 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty') === 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty') === 'Hard')>Hard</option>
            </select>
        </div>

        <br>

        <div>
            <label for="is_active">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                Active
            </label>
        </div>

        <br>

        <button type="submit">Create Course</button>
    </form>

    <br>

    <a href="/courses">Back to Courses</a>

</body>
</html>
