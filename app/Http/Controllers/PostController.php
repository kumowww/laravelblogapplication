<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->route('locale', 'en');

        return view('posts.index', [
            'locale' => $locale,
            'posts' => Post::with('user')->latest()->paginate(10),
        ]);
    }

    public function create(Request $request)
    {
        $locale = $request->route('locale', 'en');
        return view('posts.create', ['locale' => $locale]);
    }

    public function store(Request $request)
    {
        $locale = $request->route('locale', 'en');
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post = $request->user()->posts()->create($validated);

        return redirect()
            ->route('posts.show', ['locale' => $locale, 'post' => $post])
            ->with('success', __('messages.post_created'));
    }

    public function show(Request $request, string $locale, Post $post)
    {
        return view('posts.show', [
            'locale' => $locale,
            'post' => $post->load('user'),
        ]);
    }
}