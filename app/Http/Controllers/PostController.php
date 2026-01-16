<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    
    

public function index(Request $request) {
    
    $query = Post::orderBy('created_at', 'desc');

    
    if($request->has('search')) {
        $search = $request->get('search');
        
        $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    
    $posts = $query->get();
    
    return view('welcome', compact('posts'));
    }

    
    public function create() {
        return view('create');
    }

    
    public function store(Request $request) {
        
        $request->validate([
            'title' => 'required',
            'image' => 'required|image',
            'pin' => 'required|numeric|digits:4',
        ]);

        
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);

        
        $post = new Post();
        $post->title = $request->title;
        $post->description = $request->description;
        $post->type = $request->type;
        $post->phone = $request->phone;
        $post->pin = $request->pin;
        $post->image = $imageName;
        $post->save();

        return redirect()->route('home')->with('success', 'Post added successfully!');
    }

    
    public function show($id) {
        $post = Post::find($id);
        return view('show', compact('post'));
    }

    
    public function destroy(Request $request, $id) {
        $post = Post::find($id);
        if($post->pin == $request->input('pin_check')) {
            $post->delete();
            return redirect()->route('home')->with('success', 'Item deleted!');
        } else {
            return back()->with('error', 'Wrong PIN!');
        }
    }
}