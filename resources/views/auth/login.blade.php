@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="form-container">
    <h1>Login</h1>
    <p>Sign in to your account to continue.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ url('/register') }}">Register here</a>
    </p>
</div>
@endsection
