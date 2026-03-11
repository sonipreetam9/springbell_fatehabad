<?php

namespace App\Http\Controllers;

use App\Models\BlogModel;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function NewsPage()
    {

        $news = BlogModel::where('type', 'news')->orderBy('id', 'DESC')->get();
        return view('news', compact('news'));

    }

    public function NewsDetailPage($id)
    {

        $news = BlogModel::where('id', $id)->first();
        $relatedNews = BlogModel::where('id', $id)
            ->where('type', $news->type)
            ->orderBy('id', 'DESC')
            ->limit(3)
            ->get();
        return view('news-details', compact('news', 'relatedNews'));

    }

}
