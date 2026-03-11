<?php

namespace App\Http\Controllers;

use App\Models\RankStudentModel;
use Illuminate\Http\Request;

class RankStudentController extends Controller
{
    
    public function RankStudentIndex()
    {
        $students = RankStudentModel::where('type', 'rank-student')->orderBy('id', 'DESC')->get();
        
        return view('rank-students', compact('students'));
    }

}
