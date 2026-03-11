<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminMainController extends Controller
{
    public function MainIndex()
    {
        return view('admin.main');
    }
}
