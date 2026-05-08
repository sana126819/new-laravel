@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        <div class="card" style="text-align: center;">
            <h3>📝 Posts</h3>
            <p style="font-size: 48px; font-weight: bold;">{{ $totalPosts }}</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3>🎬 Videos</h3>
            <p style="font-size: 48px; font-weight: bold;">{{ $totalVideos }}</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3>⚡ Actions</h3>
            <a href="/posts/create" class="btn btn-primary">+ New Post</a>
        </div>
    </div>
    
   
@endsection