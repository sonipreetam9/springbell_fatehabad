<?php

namespace App\Http\Controllers;

use App\Models\MandatoryDisclosureModel;
use Illuminate\Http\Request;
use App\Models\AdminMandatoryDisclosureContentModel;
class DisclosureController extends Controller
{

    public function DisclosureIndex()
    {
        $datas=MandatoryDisclosureModel::with('contents')->get();
        
        return view('disclosure', compact('datas'));
    }

}
