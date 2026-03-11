<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use App\Models\GalleryModel;

class AdminGalleryController extends Controller
{

    public function AdminGallery()
    {
        $gallery = GalleryModel::all(); 
        return view('admin.add_gallery', compact('gallery'));
    }

    public function AdminGalleryCreate(Request $request)
    {
        // File Upload
        $file_name = rand() . '.' . $request->file('file')->getClientOriginalExtension();
        $request->file('file')->move(public_path('Upload'), $file_name);

        // Save to database
        $gallery = new GalleryModel();
        $gallery->file = $file_name;
        $gallery->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Gallery Image uploaded successfully!');
    }

    public function AdminGalleryDelete($id)
    {
        $gallery = GalleryModel::findOrFail($id);
        $gallery->delete();
        return redirect()->back()->with('success', 'Gallery Image deleted successfully!');
    }

}
