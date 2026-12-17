
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <h1>Add New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @include('courses._form')
    </form>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
        Back to Courses
    </a>
@endsection
