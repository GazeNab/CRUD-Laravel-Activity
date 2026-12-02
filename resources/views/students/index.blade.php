@extends('layout')
@section('title', 'Students')

@section('content')
<h2>List of Students</h2>

<a href="/students/create" class="btn btn-green">+ Add Student</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Course</th>
            <th>Year</th>
            <th>Section</th>
            <th>Status</th>
            <th>Created at</th>
            <th>Updated at</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->student_id }}</td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->year }}</td>
                <td>{{ $student->section }}</td>
                <td>{{ $student->status }}</td>
                <td>{{ $student->created_at }}</td>
                <td>{{ $student->updated_at }}</td>
                <td>
                    <a href="/students/{{ $student->id }}/edit" class="btn btn-blue">Edit</a>

                    <form method="POST" action="/students/{{ $student->id }}" style="display:inline;"
                          onsubmit="return confirm('Delete this student?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-red">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection