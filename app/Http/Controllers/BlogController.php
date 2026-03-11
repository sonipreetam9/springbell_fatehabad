<?php

namespace App\Http\Controllers;
use App\Models\BlogModel;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function BlogPage()
    {
        $blogs = BlogModel::where('type', 'blog')->orderBy('id', 'DESC')->get();
        return view('blog', compact('blogs'));
    }

    public function BlogDetailPage($id)
    {
        $blog = BlogModel::findOrFail($id);
        $relatedBlogs = BlogModel::where('id', $id)
            ->where('type', $blog->type)
            ->orderBy('id', 'DESC')
            ->limit(3)
            ->get();
        return view('blog-detail', compact('blog', 'relatedBlogs'));
    }
}
