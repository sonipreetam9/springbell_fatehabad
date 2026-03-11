<?php

namespace App\Http\Controllers;

use App\Models\AboutModel;
use App\Models\BlogModel;
use App\Models\RankStudentModel;
use App\Models\ReviewModel;
use Illuminate\Http\Request;

class IndexController extends Controller
{

    public function IndexPage()
    {
        $about = AboutModel::first();
        $news = BlogModel::where('type', 'news')->orderBy('id', 'DESC')->get();
        $rankstudent = RankStudentModel::where('type', 'rank-student')->orderBy('id', 'DESC')->limit(5)->get();
        $reviews = ReviewModel::orderBy('id', 'DESC')->get();
        return view('index', compact('about', 'news', 'rankstudent', 'reviews'));
    }

}
