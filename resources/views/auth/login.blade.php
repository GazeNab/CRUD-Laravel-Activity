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





<!-- PARA SA DATABASE -->
<!-- CREATE DATABASE IF NOT EXISTS app-demo;
USE app-demo;

CREATE TABLE IF NOT EXISTS students (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    course VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY students_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -->