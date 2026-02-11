<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
            ['name' => 'Alice Johnson', 'active' => true],
            ['name' => 'Bob Martin', 'active' => false],
            ['name' => 'Carmen Diaz', 'active' => true],
            ['name' => 'David Lee', 'active' => false],
        ];

        return view('students.index', compact('students'));
    }
}
