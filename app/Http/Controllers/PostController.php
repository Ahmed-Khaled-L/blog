<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    //
    public function index()
    {
        // select * from posts
        $postsFromDB = Post::all();

        // dd($postsFromDB);
        return view('posts.index', ['posts' => $postsFromDB]);
    }
    public function show(Post $post) // route model binding
    {

        // dd($post);
        // select * from posts where id = $postId
        // $singlePostFromDB = Post::findOrFail($post); // 404 error if not found
        // alternative
        // $singlePostFromDB = Post::where('id', $postId)->first();

        // alternative
        // $singlePostFromDB = Post::where('id', $postId)->get();

        // if (!$singlePostFromDB) {
        //     abort(404);
        //     return to_route('posts.index');
        // }

        // $singlePost = ['id' => $post->id, 'title' => 'PHP', 'posted_by' => 'Ahmed', 'created_at' => '2025-10-10 09:00:00', 'content' => 'This is the content of the sample post.'];
        return view('posts.show', ['post' => $post]);
    }
    public function create()
    {

        $allUsers = User::all();
        return view('posts.create', ['users' => $allUsers]);
    }
    public function store()
    {

        // validation code here
        request()->validate([
            'title' => 'required|min:5|max:255',
            'content' => 'required|min:10',
            'user_id' => 'required|exists:users,id'
        ]);
        // get the user data
        $data = request()->all(); // first method

        /* 
        * second method
        $title = request->title;
        $content = request->content;
        $postCreator = request->posted_by;
        */


        // store the user data in the database

        // first method 
        // $newPost = new Post();
        // $newPost->title = $data['title'];
        // $newPost->content = $data['content'];

        // $newPost->save();

        // second method
        Post::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => $data['user_id']
        ]);

        // rediect the user to the index page
        return to_route('posts.index');
    }
    public function edit(Post $post)
    {
        $allUsers = User::all();
        // dd($allUsers);

        return view('posts.edit', ['users' => $allUsers, 'post' => $post]);
    }
    public function update(Post $post)
    {
        // get the user data
        request()->validate([
            'title' => 'required|min:5|max:255',
            'content' => 'required|min:10',
            'user_id' => 'required|exists:users,id'
        ]);

        $data = request()->all(); // first method

        /* 
        * second method
        $title = request->title;
        $content = request->content;
        $postCreator = request->posted_by;
        */
        // update the user data in the database

        $post->update([
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => $data['user_id']
        ]);


        // rediect the user to the index page
        return to_route('posts.show',  parameters: $post->id);
    }
    public function destroy(Post $post)
    {
        // delete record from the database 
        $post->delete(); // with model events

        // second way
        // Post::where('id', $post->id)->delete(); // loosing model events


        // redirect the user to the index page
        return to_route('posts.index');
    }
}
