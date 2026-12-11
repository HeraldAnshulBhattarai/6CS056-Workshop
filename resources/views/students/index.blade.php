@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h2>Student Management</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

<a href="{{ route('students.create') }}" class="btn">+ Add New Student</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="{{ route('students.edit', $student->id) }}">Edit</a>

                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger" onclick="return confirm('Delete this student?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students registered yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
