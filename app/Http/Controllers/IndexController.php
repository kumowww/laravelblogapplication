<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->route('locale') ?? 'en';
        app()->setLocale($locale);
        
        return view('index', [
            'locale' => $locale,
            'posts' => Post::with('user')->latest()->take(3)->get(),
        ]);
    }
}