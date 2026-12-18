<nav class="navbar">
    <div class="container navbar-content">

        <a href="{{ url('/') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">

            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>

                <span>{{ Auth::user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth

        </div>
    </div>
</nav>
