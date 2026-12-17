
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @include('courses._form')
    </form>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
        Back to Courses
    </a>
@endsection
