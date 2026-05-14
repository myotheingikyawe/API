<?php

namespace App\Http\Controllers;

use App\Classes\Test;
use App\Http\Requests\StorePostRequest;
use App\Mail\PostCreated;
use App\Mail\PostStored;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Request;

class HomeController extends Controller
{
    // 2. You must add this line INSIDE the class
    use AuthorizesRequests;

    public function index(Request $request)
    {
            //dd(config('aprogrammer.info.third'));
   // Mail::raw('Hello World',function($msg){
    //$msg->to('myo@gmail.com')->subject('AP Index Function');
    //});

        $data = Post::where('user_id', auth()->id())->orderBy('id', 'desc')->get();
        $request->session()->flash('status','Task was successful');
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

       $post=Post::create($validated + ['user_id'=>Auth::user()->id]);
//Mail::to('myo@gmail.com')->send(new PostCreated());
        return redirect('/posts')->with('status',config('aprogrammer.message.created'));
    }

    public function show(Post $post,Test $test)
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
