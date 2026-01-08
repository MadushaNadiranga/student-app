<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function welcome(){
        $students = Student::all ();
        return view ('welcome',['students' => $students]);
    }

    public function create(){
        return view('create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'mobile' => 'required',
        ]);

        $newStudent = Student::create($data);
        return redirect(route('student.create'));

    }

    public function edit(Student $student){
        return view('student.edit', ['student' => $student]);
    }

    public function update(Student $student, Request $request){
        $data = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'mobile' => 'required',
        ]);
        $student -> update($data);
        return redirect(route('student.create'));
    }

    public function delete(Student $student){
        $student -> delete();
        return redirect(route('welcome'));
    }
}
