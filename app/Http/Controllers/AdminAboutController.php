<?php

namespace App\Http\Controllers;

use App\Models\AboutModel;
use Illuminate\Http\Request;

class AdminAboutController extends Controller
{
    public function AdminAbout()
    {
        $data = AboutModel::all();
        return view('admin.about', compact('data'));
    }

    public function AdminAboutCreate(Request $request)
    {
        // Check if already one about record exists
        $exists = AboutModel::first();

        if ($exists) {
            return redirect()->back()->with('error', 'About section already exists. You can update or delete it.');
        }

        // Validation
        $request->validate([
            'title' => 'required',
            'file' => 'required|mimes:jpg,jpeg,png|max:2048',
            'short_about' => 'required',
            'long_about' => 'required',
        ]);

        // File Upload
        $file_name = rand() . '.' . $request->file('file')->getClientOriginalExtension();
        $request->file('file')->move(public_path('Upload'), $file_name);

        // Save to database
        $about = new AboutModel();
        $about->title = $request->title;
        $about->file = $file_name;
        $about->short_about = $request->short_about;
        $about->long_about = $request->long_about;
        $about->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'About content created successfully!');
    }

    public function AdminAboutUpdatePage($id)
    {
        $data = AboutModel::findOrFail($id);
        return view('admin.update_about', compact('data'));
    }

    public function AdminAboutUpdate(Request $request, $id)
    {

        $about = AboutModel::findOrFail($id);
        if ($request->hasFile('file')) {
            $file_name = time() . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('Upload'), $file_name);
            $about->file = $file_name;
        }
        $about->title = $request->title;
        $about->short_about = $request->short_about;
        $about->long_about = $request->long_about;
        $about->save();

        // Redirect back with success message
        return redirect()->route('admin.about')->with('success', 'About Content updated successfully!');
    }

    public function AdminAboutDelete($id)
    {
        $about = AboutModel::findOrFail($id);
        $about->delete();

        return redirect()->route('admin.about')->with('success', 'About Content deleted successfully!');
    }

}
