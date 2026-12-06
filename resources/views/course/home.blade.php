@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Training Institute</h1>

    <p>Manage courses and students for the institute.</p>

    @guest
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}" class="btn">Go to Courses</a>
    @endauth
@endsection
