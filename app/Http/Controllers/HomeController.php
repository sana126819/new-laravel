<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class HomeController extends Controller
{
 
    public function index()
    {
        // Get only posts (not videos), most recent first
        $posts = Post::withoutGlobalScope('posts_only')
            ->where('type', 'post')
            ->latest()
            ->paginate(6);
        
        return view('home', compact('posts'));
    }

}
