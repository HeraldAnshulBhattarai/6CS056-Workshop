
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @include('students._form')
    </form>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back to Students
    </a>
@endsection
