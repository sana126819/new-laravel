<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-container">
        
        {{-- SIDEBAR --}}
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>📝 Blog Admin</h2>
            </div>
            <div class="sidebar-nav">
                <a href="{{ url('/posts') }}">
                    <span>📄</span> All Posts
                </a>
                <a href="{{ url('/posts/create') }}">
                    <span>➕</span> Add New Post
                </a>
                <a href="{{ url('/dashboard') }}">
                    <span>📊</span> Dashboard
                </a>
            </div>
        </div>
        
        {{-- MAIN CONTENT --}}
        <div class="main-content">
            <div class="top-bar">
                <h1>@yield('header', 'Dashboard')</h1>
            </div>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @yield('content')
        </div>
        
    </div>
</body>
</html>