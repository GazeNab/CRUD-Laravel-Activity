@extends('layout')
@section('title', 'Edit Student')

@section('content')
<div class="form-box">
    <h2>Edit Student</h2>

    <form method="POST" action="/students/{{ $student->id }}">
        @csrf
        @method('PUT')

        <label>Student ID</label>
        <input type="text" name="student_id" value="{{ old('student_id', $student->student_id) }}">
        @error('student_id') <div class="error">{{ $message }}</div> @enderror

        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}">
        @error('full_name') <div class="error">{{ $message }}</div> @enderror

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course', $student->course) }}">
        @error('course') <div class="error">{{ $message }}</div> @enderror

        <label>Year</label>
        <select name="year">
            @foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $y)
                <option value="{{ $y }}" {{ old('year', $student->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        @error('year') <div class="error">{{ $message }}</div> @enderror

        <label>Section</label>
        <input type="text" name="section" value="{{ old('section', $student->section) }}">
        @error('section') <div class="error">{{ $message }}</div> @enderror

        <label>Status</label>
        <select name="status">
            @foreach (['Active', 'Inactive'] as $s)
                <option value="{{ $s }}" {{ old('status', $student->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <button class="btn btn-blue">Update</button>
        <a href="/students" class="btn btn-gray">Cancel</a>
    </form>
</div>
@endsection