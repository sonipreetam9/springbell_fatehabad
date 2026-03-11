<?php

namespace App\Http\Controllers;

use App\Models\GalleryModel;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function GalleryPage()
    {
        $gallery = GalleryModel::all();
        return view('gallery', compact('gallery'));
    }
}
