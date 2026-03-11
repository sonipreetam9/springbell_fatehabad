<?php

namespace App\Http\Controllers;

use App\Models\StaffModel;
use Illuminate\Http\Request;

class StaffController extends Controller
{

    public function StaffPage()
    {
        $staff = StaffModel::orderBy('id', 'desc')->get();
        return view('staff', compact('staff'));
    }

}
