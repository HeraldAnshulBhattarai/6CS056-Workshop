
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>

    <table>
        <tr>
            <th>ID</th>
            <td>{{ $student->id }}</td>
        </tr>

        <tr>
            <th>Name</th>
            <td>{{ $student->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $student->phone }}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>{{ $student->address ?? 'Not provided' }}</td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td>
                {{ $student->date_of_birth
                    ? $student->date_of_birth->format('d M Y')
                    : 'Not provided' }}
            </td>
        </tr>

        <tr>
            <th>Age</th>
            <td>{{ $student->age ?? 'N/A' }}</td>
        </tr>
    </table>

    <a href="{{ route('students.edit', $student) }}" class="btn btn-success">
        Edit Student
    </a>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back to Students
    </a>
@endsection
