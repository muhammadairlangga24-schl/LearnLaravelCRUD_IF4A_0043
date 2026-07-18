<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image_url' => 'nullable|url',
            'publisher' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'source_url' => 'nullable|url',
            'published' => 'sometimes|boolean',
        ]);

        Post::create($data);

        return redirect('/posts')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image_url' => 'nullable|url',
            'publisher' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'source_url' => 'nullable|url',
            'published' => 'sometimes|boolean',
        ]);

        $post->update($data);

        return redirect('/posts')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect('/posts')->with('success', 'Berita berhasil dihapus.');
    }
}

