<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = Post::orderBy('created_at', 'desc')->paginate(2);
        return view('blog.index', compact('news'));
    }

    public function show(Post $news)
    {
        $news = Post::find($news);
        return view('blog.show', compact('news'));
    }
}
