<?php

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/blog', function () {
    $posts = Post::query()
        ->latest('published_at')
        ->latest()
        ->get();

    return view('admin.blog', ['posts' => $posts]);
});

Route::post('/admin/blog', function (Request $request) {
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:120'],
        'body' => ['required', 'string', 'max:20000'],
    ]);

    Post::create([
        'title' => $validated['title'],
        'body' => $validated['body'],
        'published_at' => now(),
    ]);

    return redirect('/admin/blog')->with('status', 'Post published.');
});
