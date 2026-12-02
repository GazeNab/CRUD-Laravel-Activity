@extends('layout')
@section('title', 'Login')

@section('content')
<div class="form-box">
    <h2>Login</h2>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button class="btn btn-blue">Login</button>
    </form>

    <p>No account yet? <a href="/register">Register</a></p>
</div>
@endsection