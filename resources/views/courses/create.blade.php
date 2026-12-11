@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<h2>Add New Course</h2>

@if($errors->any())
    <ul class="error">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <label>Course Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <label>Description</label>
    <textarea name="description" required>{{ old('description') }}</textarea>

    <label>Duration (Weeks)</label>
    <input type="number" name="duration" min="1" value="{{ old('duration') }}" required>

    <label>Fee</label>
    <input type="number" name="fee" min="0" step="0.01" value="{{ old('fee') }}" required>

    <label>Difficulty</label>
    <select name="difficulty" required>
        <option value="">Select Difficulty</option>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>

    <label>Status</label>
    <select name="is_active" required>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>

    <button type="submit">Save Course</button>
    <a href="{{ route('courses.index') }}">Cancel</a>
</form>

@endsection
