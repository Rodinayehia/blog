<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\HTTP\Controllers\Controller;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index','show']); 
    }

    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        return view('posts.index',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*$data = */$request->validate([
            'title'        => ['required','string','max:255'],
            'content'      => ['required','string'],
            'is_published' => ['sometimes','boolean'],
        ]);

        /*$data['user_id'] = auth()->id();
        $data['is_published'] = $request->has('is_published') ? $data['is_published'] : false;
        if ($data['is_published']) {
            $data['published_at'] = now();
        }*/

       //$request->user()->posts()->create($data);
       // Post::create($data);
        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->user_id = auth()->id();
        $post->save();
 
        return redirect()->route('posts.index')->with('success','Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(post $post)
    {
        return view('posts.show',compact ('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(post $post)
    {
        $this->authorizeOwner($post);
        return view('posts.edit',compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, post $post)
    {
         $this->authorizeOwner($post);

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'content'  => ['required','string'],
        ]); 

        $post->update($data);

        return redirect()->route('posts.show', $post)->with('success','Post updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(post $post)
    {
        $this->authorizeOwner($post);
        $post->delete();
        return redirect()->route('posts.index')->with('success','Post deleted successfully.');
    }
    private function authorizeOwner(post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403,'Unauthorized action.');
        }
    }
    /* protected function authorizeOwner(Post $post)
    {
        abort_if($post->user_id !== auth()->id(), 403);
    }*/

}
