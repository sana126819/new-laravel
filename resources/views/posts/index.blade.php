{{-- 
    ============================================
    FILE: resources/views/posts/index.blade.php
    PURPOSE: Displays ALL posts in a table with edit/delete buttons
    ============================================
--}}

{{-- 1. INHERITANCE: @extends tells Laravel to use layouts/app.blade.php as the shell --}}
@extends('layouts.app')

{{-- 2. METADATA: @section('title', ...) fills the <title> tag in the layout --}}
@section('title', 'All Posts')

{{-- 3. PAGE HEADER: @section('header', ...) fills the top bar heading --}}
@section('header', 'All Posts')

{{-- 4. MAIN CONTENT: Everything between @section('content') and @endsection goes into layout's @yield('content') --}}
@section('content')
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Images</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- 5. THE LOOP: @foreach - $posts comes from PostController@index --}}
                @foreach($posts as $post)
                <tr>
                    {{-- 6. DATA ECHO: {{ ... }} automatically escapes HTML to prevent XSS attacks --}}
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>
                        {{-- Show thumbnail if exists, otherwise main image, otherwise "No image" --}}
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" width="50" height="50" style="object-fit: cover;">
                        @elseif($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" width="50" height="50" style="object-fit: cover;">
                        @else
                            No image
                        @endif
                    </td>
                    <td>
                        {{-- 7. EDIT LINK: Standard URL structure for editing a specific ID --}}
                        <a href="/posts/{{ $post->id }}/edit" class="btn btn-edit">Edit</a>
                        
                        {{-- 8. DELETE FORM: Browsers only support GET and POST. To perform DELETE, we spoof the method --}}
                        <form method="POST" action="/posts/{{ $post->id }}" style="display: inline;">
                            {{-- 9. SECURITY: @csrf generates a hidden token. REQUIRED. --}}
                            @csrf
                            {{-- 10. METHOD SPOOFING: Tells Laravel to treat this POST as a DELETE request --}}
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        <table>
        
        <div style="margin-top: 20px;">
            {{-- 11. NAVIGATION: Link to the 'create' route --}}
            <a href="/posts/create" class="btn btn-primary">+ Add New Post</a>
        </div>
    </div>
@endsection