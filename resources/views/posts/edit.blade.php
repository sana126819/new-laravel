{{-- ============================================
     FILE: resources/views/posts/edit.blade.php
     PURPOSE: Edit existing post form with current data
     ============================================ --}}

@extends('layouts.app')

@section('title', 'Edit Post')
@section('header', 'Edit Post')

@section('content')
    <div class="card">
        <form method="POST" action="/posts/{{ $post->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="{{ $post->title }}" required>
            </div>
            
            <div class="form-group">
                <label>Body</label>
                <textarea name="body" required>{{ $post->description }}</textarea>
            </div>
            
            <div class="form-group">
                <label>Main Image</label>
                <input type="file" name="image" accept="image/*">
                @if($post->image)
                    <br>
                    <small>Current image:</small>
                    <img src="{{ asset('storage/' . $post->image) }}" width="50">
                @endif
            </div>
            
            <div class="form-group">
                <label>Thumbnail (Small preview)</label>
                <input type="file" name="thumbnail" accept="image/*">
                @if($post->thumbnail)
                    <br>
                    <small>Current thumbnail:</small>
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" width="50">
                @elseif($post->image)
                    <br>
                    <small>Using main image as thumbnail</small>
                @endif
            </div>
            
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="/posts">Cancel</a>
        </form>
    </div>
@endsection