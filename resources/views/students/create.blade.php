
@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <h1>Add New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @include('students._form')
    </form>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back to Students
    </a>
@endsection
