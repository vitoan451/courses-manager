<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
   public function store(Request $request)
{
    $student = Student::firstOrCreate(
        ['email'=>$request->email],
        ['name'=>$request->name]
    );

    Enrollment::create([
        'course_id'=>$request->course_id,
        'student_id'=>$student->id
    ]);
}public function index($course_id)
{
    $enrollments = Enrollment::with('student')
        ->where('course_id',$course_id)
        ->get();

    return view('enrollments.index', compact('enrollments'));
}
}
