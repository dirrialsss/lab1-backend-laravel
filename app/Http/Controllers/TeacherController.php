<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // Головна сторінка - список всіх викладачів
    public function index()
    {
        $teachers = DB::select('SELECT * FROM teachers');
        return view('index', ['teachers' => $teachers]);
    }
    
    // Сторінка конкретного викладача
    public function show($id)
    {
        $teacher = DB::select('SELECT * FROM teachers WHERE id = ?', [$id]);
        if (empty($teacher)) {
            abort(404);
        }
        $courses = DB::select('SELECT * FROM courses WHERE teacher_id = ?', [$id]);
        return view('show', [
            'teacher' => $teacher[0],
            'courses' => $courses
        ]);
    }
}