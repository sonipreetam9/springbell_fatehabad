<?php

namespace App\Http\Controllers;
use App\Models\BlogModel;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{

    public function AdminBlog()
    {
        return view('admin.add_blog');
    }

    public function AdminBlogCreate(Request $request)
    {
        // Validate the input
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'file' => 'required|file', // Adjust file types and size as needed
            'long_description' => 'required|string',
        ]);

        // Handle the uploaded file
        $file = $request->file('file');
        $file_name = rand() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('Upload'), $file_name);

        // Save to database
        $blog = new BlogModel();
        $blog->title = $request->title;
        $blog->type = $request->type;
        $blog->file = $file_name;
        $blog->long_description = $request->long_description;
        $blog->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Blog content created successfully!');
    }

    public function AdminBlogView()
    {
        $blogs = BlogModel::orderBy('id', 'desc')->get();
        return view('admin.all_blogs', compact('blogs'));
    }

    public function AdminBlogDetail($id)
    {
        $blog = BlogModel::findOrFail($id);
        return view('admin.edit_blog', compact('blog'));
    }

    public function AdminBlogUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'file' => 'nullable',
            'long_description' => 'required',
        ]);

        $blog = BlogModel::findOrFail($id);
        if ($request->hasFile('file')) {
            $file_name = rand() . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('Upload'), $file_name);
            $blog->file = $file_name;
        }
        $blog->title = $request->title;
        $blog->type = $request->type;
        $blog->long_description = $request->long_description;
        $blog->save();

        // Redirect back with success message
        return redirect()->route('admin.blog.page')->with('success', 'Blog Content updated successfully!');
    }

    public function AdminBlogDelete($id)
    {
        $blog = BlogModel::findOrFail($id);
        $blog->delete();

        return redirect()->back()->with('success', 'Blog content deleted successfully!');
    }

}
