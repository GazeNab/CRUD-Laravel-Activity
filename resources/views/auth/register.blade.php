@extends('layout')
@section('title', 'Register')

@section('content')
<div class="card form-box">
    <p>Create Account</p>
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name">
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm password">

        <button class="btn btn-green btn-full">Register</button>
    </form>

    <p class="center">Already have an account? <a href="/login">Login</a></p>
</div>
@endsection