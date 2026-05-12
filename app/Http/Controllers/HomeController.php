<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Category;
use App\Models\Post;
// 1. You must import this namespace
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HomeController extends Controller
{
    // 2. You must add this line INSIDE the class
    use AuthorizesRequests;

    public function index()
    {


        $data = Post::where('user_id', auth()->id())->orderBy('id', 'desc')->get();
        return view('home', compact('data'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('create', compact('categories'));
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        Post::create($validated);

        return redirect('/posts');
    }

    public function show(Post $post)
    {
        // This will now work because of the 'use AuthorizesRequests' above
        $this->authorize('view', $post);
        return view('show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('view', $post);
        $categories = Category::all();
        return view('edit', compact('post', 'categories'));
    }

    public function update(StorePostRequest $request, Post $post)
    {
        // Good practice to check permission before updating
        $this->authorize('update', $post);

        $validated = $request->validated();
        $post->update($validated);
        return redirect('/posts');
    }

    public function destroy(Post $post)
    {
        // Good practice to check permission before deleting
        $this->authorize('delete', $post);

        $post->delete();
        return redirect('/posts');
    }
}
