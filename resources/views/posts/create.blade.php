@extends('layouts.app')

@section('title', 'Create Post')
@section('header', 'Create New Post')

@section('content')
    <div class="card">
        {{-- enctype="multipart/form-data" is REQUIRED for file uploads --}}
        <form method="POST" action="/posts" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" required>
            </div>
            
            <div class="form-group">
                <label>Body (Description) *</label>
                <textarea name="body" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Main Image</label>
                <input type="file" name="image" accept="image/*">
                <small>Main banner image for the post</small>
            </div>
            
            <div class="form-group">
                <label>Thumbnail (Small preview)</label>
                <input type="file" name="thumbnail" accept="image/*">
                <small>Small preview image (optional). Leave empty to use main image.</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Post</button>
            <a href="/posts">Cancel</a>
        </form>
    </div>
@endsection

{{--
FLOW:
1. Form submits to POST /posts
2. Route: Route::post('/posts', [PostController::class, 'store']);
3. Laravel calls PostController@store() method
4. store() saves title, body, image, thumbnail to database
5. Redirects back to /posts
6. You see your new post in the list with image
--}}