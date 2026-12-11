@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h2>Edit Course</h2>

@if($errors->any())
    <ul class="error">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course Name</label>
    <input type="text" name="name" value="{{ old('name', $course->name) }}" required>

    <label>Description</label>
    <textarea name="description" required>{{ old('description', $course->description) }}</textarea>

    <label>Duration (Weeks)</label>
    <input type="number" name="duration" min="1" value="{{ old('duration', $course->duration) }}" required>

    <label>Fee</label>
    <input type="number" name="fee" min="0" step="0.01" value="{{ old('fee', $course->fee) }}" required>

    <label>Difficulty</label>
    <select name="difficulty" required>
        <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>

    <label>Status</label>
    <select name="is_active" required>
        <option value="1" {{ old('is_active', $course->is_active) == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('is_active', $course->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
    </select>

    <button type="submit">Update Course</button>
    <a href="{{ route('courses.index') }}">Cancel</a>
</form>

@endsection
