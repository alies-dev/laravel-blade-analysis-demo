<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return view('posts.index', [
            'posts' => Post::query()->latest()->get(),
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(Post $post): View
    {
        return view('posts.show', ['post' => $post, 'preview' => false]);
    }

    public function preview(Post $post): View
    {
        return view('posts.show', ['post' => $post, 'previev' => true]);
    }
}
