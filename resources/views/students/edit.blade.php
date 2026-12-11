@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<h2>Edit Student</h2>

@if($errors->any())
    <ul class="error">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $student->name) }}" required>

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $student->email) }}" required>

    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" required>

    <label>Address</label>
    <textarea name="address">{{ old('address', $student->address) }}</textarea>

    <label>Date of Birth</label>
    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}">

    <button type="submit">Update Student</button>
    <a href="{{ route('students.index') }}">Cancel</a>
</form>

@endsection
