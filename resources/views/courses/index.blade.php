
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h2>Course Management</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

<a href="{{ route('courses.create') }}" class="btn">+ Add New Course</a>
<a href="{{ route('students.index') }}" class="btn">View Students</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Duration (Weeks)</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No courses available yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
