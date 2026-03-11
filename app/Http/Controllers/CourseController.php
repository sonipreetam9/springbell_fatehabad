<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function CoursePage()
    {
    
        return view('course');
        
    }

    public function CourseDetail()
    {
        return view('course-detail');
    }
}
