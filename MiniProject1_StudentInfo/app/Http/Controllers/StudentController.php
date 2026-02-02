<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
            ['id' => 1, 'name' => 'Reachny'],
            ['id' => 2, 'name' => 'Sara'],
            ['id' => 3, 'name' => 'Jeny'],
        ];

        return view('students.index', compact('students'));
    }

    public function show($id)
    {
        $students = [
            ['id' => 1, 'name' => 'Reachny'],
            ['id' => 2, 'name' => 'Sara'],
            ['id' => 3, 'name' => 'Jeny'],
        ];

        $student = collect($students)->firstWhere('id', $id);

        if (!$student) {
            return "Student not found";
        }

        return "Student ID: {$student['id']} | Student Name: {$student['name']}";
    }
}