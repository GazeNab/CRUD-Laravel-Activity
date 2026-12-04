@extends('layout')
@section('title', 'Login')

@section('content')
<div class="card form-box">
    <p>Welcome Back!</p>
    <h2>Login</h2>

    <form method="POST" action="/login">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button class="btn btn-navy btn-full">Login</button>
    </form>

    <p class="center">No account yet? <a href="/register">Register</a></p>
</div>
@endsection