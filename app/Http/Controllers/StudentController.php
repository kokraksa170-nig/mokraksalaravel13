<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function displaystudent()
    {
        return view('student.list_student');
    }
    public function getstudentbyid(int $id)
    {
        return view('student.add_student')->with('studentid', $id);
    }
}
