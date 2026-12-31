<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //1
    public function displaystudent(){
        return view('student.liststudent');
    }
    //rounte 2
    public function addstudentbyid(int $id){
        return view('student.liststudent')->with('studentid', $id);
    }
}
