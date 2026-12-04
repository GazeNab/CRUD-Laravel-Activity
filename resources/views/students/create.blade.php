@extends('layout')
@section('title', 'Add Student')

@section('content')
<div class="card form-box wide">
    <h2>Add Student</h2>

    <form method="POST" action="/students">
        @csrf

        <div class="grid">
            <div>
                <label>Student ID</label>
                <input type="text" name="student_id" value="{{ old('student_id') }}">
                @error('student_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}">
                @error('full_name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label>Course</label>
                <input type="text" name="course" value="{{ old('course') }}">
                @error('course') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label>Year</label>
                <select name="year">
                    <option value="">-- Select --</option>
                    <option value="1st Year" {{ old('year') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                    <option value="2nd Year" {{ old('year') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3rd Year" {{ old('year') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4th Year" {{ old('year') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
                @error('year') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label>Section</label>
                <input type="text" name="section" value="{{ old('section') }}">
                @error('section') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="">-- Select --</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-green">Save</button>
            <a href="/students" class="btn btn-gray">Cancel</a>
        </div>
    </form>
</div>
@endsection