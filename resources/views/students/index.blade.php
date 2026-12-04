@extends('layout')
@section('title', 'Students')

@section('content')
<div class="card">
    <div class="top-bar">
        <h2>List of Students</h2>
    </div>

    <div class="tools">
        <input type="text" id="search" placeholder="Search students...">
        <a href="/students/create" class="btn btn-green">+ Add Student</a>
    </div>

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
                    <td>
                        <span class="pill {{ $student->status == 'Active' ? 'pill-active' : 'pill-inactive' }}">
                            {{ $student->status }}
                        </span>
                    </td>
                    <td>{{ $student->created_at }}</td>
                    <td>{{ $student->updated_at }}</td>
                    <td>
                        <a href="/students/{{ $student->id }}/edit" class="btn btn-blue btn-small">Edit</a>

                        <form method="POST" action="/students/{{ $student->id }}"
                              onsubmit="return confirm('Delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-red btn-small">Delete</button>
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
</div>

<script>
    // Hide rows that don't match the search text
    document.getElementById('search').addEventListener('keyup', function () {
        var text = this.value.toLowerCase();
        document.querySelectorAll('tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(text) ? '' : 'none';
        });
    });
</script>
@endsection