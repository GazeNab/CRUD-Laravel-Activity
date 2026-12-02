<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students',
            'full_name'  => 'required',
            'course'     => 'required',
            'year'       => 'required',
            'section'    => 'required',
            'status'     => 'required',
        ]);

        Student::create($validated);

        return redirect('/students')->with('success', 'Student added successfully!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'full_name'  => 'required',
            'course'     => 'required',
            'year'       => 'required',
            'section'    => 'required',
            'status'     => 'required',
        ]);

        $student->update($validated);

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
}