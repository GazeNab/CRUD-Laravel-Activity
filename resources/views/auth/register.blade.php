@extends('layout')
@section('title', 'Register')

@section('content')
<div class="form-box">
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation">

        <button class="btn btn-green">Register</button>
    </form>

    <p>Already have an account? <a href="/login">Login</a></p>
</div>
@endsection