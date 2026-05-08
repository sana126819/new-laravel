<?php

// ============================================
// FILE: app/Http/Controllers/PostController.php
// PURPOSE: Handles ALL web CRUD operations for POSTS (not videos)
// ROUTES: routes/web.php
// URL: /posts, /posts/create, /posts/5/edit
// ============================================

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;  // Required for file operations

class PostController extends Controller
{
    // ============================================
    // 1. INDEX - Show ALL posts (list page)
    // ============================================
    // URL: GET /posts
    // Called when: User visits http://localhost:8000/posts
    // Returns: HTML page with table of all posts
    public function index()
    {
        // withoutGlobalScope('posts_only') = REMOVES the type='post' filter
        // ->with('admin') = Also load the admin who created each post
        $posts = Post::withoutGlobalScope('posts_only')->with('admin')->get();
        return view('posts.index', compact('posts'));
    }
    
    // ============================================
    // 2. CREATE - Show FORM to add new post
    // ============================================
    // URL: GET /posts/create
    // Called when: User clicks "Add New Post" button
    // Returns: HTML page with empty form
    public function create()
    {
        return view('posts.create');
    }
    
    // ============================================
    // 3. STORE - SAVE new post from form
    // ============================================
    // URL: POST /posts
    // Called when: User submits the create form
    // Returns: Redirect to /posts with success message
    public function store(Request $request)
    {
        // Prepare data for database
        // 'body' from form → 'description' in database
        $data = [
            'title' => $request->title,           // from form input name="title"
            'description' => $request->body,      // from form textarea name="body"
            'type' => 'post',                     // hardcoded (not from form)
        ];
        
        // ⭐ IMAGE UPLOAD - Save main image
        if($request->hasFile('image')) {
            // store('posts/images', 'public') = saves to storage/app/public/posts/images/
            $path = $request->file('image')->store('posts/images', 'public');
            $data['image'] = $path;               // Saves path like "posts/images/filename.jpg"
        }
        
        // ⭐ THUMBNAIL UPLOAD - Save small preview image (optional)
        if($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('posts/thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        Post::create($data);
        return redirect('/posts')->with('success', 'Post created!');
    }
    
    // ============================================
    // 4. EDIT - Show FORM to edit existing post
    // ============================================
    // URL: GET /posts/{id}/edit
    // Called when: User clicks "Edit" button on a post
    // Returns: HTML page with form filled with existing data
    public function edit($id)
    {
        // ⭐ Must bypass global scope to find post by ID
        $post = Post::withoutGlobalScope('posts_only')->find($id);
        return view('posts.edit', compact('post'));
    }
    
    // ============================================
    // 5. UPDATE - SAVE changes from edit form
    // ============================================
    // URL: PUT /posts/{id}
    // Called when: User submits the edit form
    // Returns: Redirect to /posts with success message
    public function update(Request $request, $id)
    {
        // ⭐ Must bypass global scope to find post
        $post = Post::withoutGlobalScope('posts_only')->find($id);
        
        // Prepare update data
        $data = [
            'title' => $request->title,
            'description' => $request->body,
        ];
        
        // ⭐ Handle main image update
        if($request->hasFile('image')) {
            // Delete old image if it exists
            if($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            // Save new image
            $path = $request->file('image')->store('posts/images', 'public');
            $data['image'] = $path;
        }
        
        // ⭐ Handle thumbnail update
        if($request->hasFile('thumbnail')) {
            if($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $path = $request->file('thumbnail')->store('posts/thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        $post->update($data);
        return redirect('/posts')->with('success', 'Post updated!');
    }
    
    // ============================================
    // 6. DESTROY - DELETE a post
    // ============================================
    // URL: DELETE /posts/{id}
    // Called when: User clicks "Delete" button and confirms
    // Returns: Redirect to /posts with success message
    public function destroy($id)
    {
        $post = Post::withoutGlobalScope('posts_only')->find($id);
        
        // Delete image files when post is deleted
        if($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        if($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        
        $post->delete();
        return redirect('/posts')->with('success', 'Post deleted!');
    }
    
    // ============================================
    // 7. DASHBOARD - Show statistics page
    // ============================================
    // URL: GET /dashboard
    // Returns: HTML page with stats cards
    public function dashboard()
    {
        $totalPosts = Post::withoutGlobalScope('posts_only')->where('type', 'post')->count();
        $totalVideos = Post::withoutGlobalScope('posts_only')->where('type', 'video')->count();
        $recentPosts = Post::withoutGlobalScope('posts_only')->where('type', 'post')->latest()->take(5)->get();
        
        return view('dashboard', compact('totalPosts', 'totalVideos', 'recentPosts'));
    }
}