<?php

namespace App\Http\Controllers;

use App\Models\RankStudentModel;
use Illuminate\Http\Request;

class AlumniController extends Controller
{

    public function AlumniIndex()
    {
        $data = RankStudentModel::where('type', 'alumni-student')->orderBy('id', 'DESC')->get();
        return view('alumni', compact('data'));
    }

    public function AlumniDetails($id)
    {
        $data = RankStudentModel::where('id', $id)->first();
        $relatedAlumni = RankStudentModel::where('type', 'alumni-student')->orderBy('id', 'DESC')->limit(4)->get();
        return view('alumni-details', compact('data', 'relatedAlumni'));
    }

}
