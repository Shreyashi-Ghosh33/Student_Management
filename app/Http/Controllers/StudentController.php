<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class StudentController extends Controller
{

public function index()
{
    $students = Student::with('course')->get();

    return view('students.index', compact('students'));
}

public function create()
{
    $courses = Course::all();

    return view('students.create', compact('courses'));
}

public function store(Request $request)
{
    Student::create($request->all());

    return redirect()->route('students.index');
}

public function edit($id)
{
    $student = Student::find($id);
    $courses = Course::all();

    return view('students.edit', compact('student','courses'));
}

public function update(Request $request, $id)
{
    $student = Student::find($id);

    $student->update($request->all());

    return redirect()->route('students.index');
}

public function destroy($id)
{
    $student = Student::find($id);

    if($student){
        $student->delete();
    }

    return redirect()->route('students.index');
}

}
