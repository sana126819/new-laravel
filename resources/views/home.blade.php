<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog - Food & Cooking Stories</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    {{-- NAVIGATION BAR --}}
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">🍳 SoulCook</a>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
                <a href="/posts">Admin</a>
                
                {{-- Search Form --}}
                <form method="GET" action="/" class="search-form">
                    <input type="text" name="search" class="search-input" placeholder="Search recipes..." value="{{ request('search') }}">
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION with background image --}}
    <section class="hero">
        <div class="hero-content">
            <h1>Soulful Cooking<br>Stories & Recipes</h1>
            <p>Discover delicious recipes, cooking tips, and food stories from passionate home cooks and professional chefs.</p>
            <div class="hero-buttons">
                <a href="#recipes" class="btn btn-primary">Explore Recipes</a>
                <a href="#about" class="btn btn-secondary">Our Story</a>
            </div>
        </div>
    </section>

    {{-- FEATURED RECIPES SECTION --}}
    <section id="recipes" class="featured">
        <h2 class="section-title">Featured Recipes</h2>
        <p class="section-subtitle">Hand-picked dishes from our community</p>
        
        @if($posts->count())
            <div class="posts-grid">
                @foreach($posts as $post)
                    <article class="post-card">
                        @if($post->thumbnail || $post->image)
                            <img class="post-image" src="{{ asset('storage/' . ($post->thumbnail ?? $post->image)) }}" alt="{{ $post->title }}">
                        @else
                            <img class="post-image" src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600" alt="Food">
                        @endif
                        <div class="post-content">
                            @if($post->category)
                                <span class="post-category">{{ $post->category }}</span>
                            @endif
                            <h3 class="post-title">
                                <a href="/post/{{ $post->id }}">{{ $post->title }}</a>
                            </h3>
                            <p class="post-excerpt">{{ Str::limit($post->description, 100) }}</p>
                            
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pagination">
                {{ $posts->links() }}
            </div>
        @else
            <p style="text-align: center;">No recipes yet. Check back soon!</p>
        @endif
    </section>

    {{-- ABOUT SECTION --}}
    <section id="about" class="about-section">
        <div class="about-container">
            <img src="https://images.unsplash.com/photo-1556910104-1c02745a6d2c?w=600" alt="Cooking" class="about-image">
            <div class="about-content">
                <h2>Our Story</h2>
                <p>SoulCook was born from a passion for authentic, soulful cooking. We believe that food brings people together, creates memories, and tells stories.</p>
                <p>Our community of home cooks and professional chefs share their favorite recipes, cooking tips, and the stories behind their dishes.</p>
                <p>Join us on this delicious journey!</p>
            </div>
        </div>
    </section>

    {{-- CONTACT SECTION --}}
    <section id="contact" class="contact-section">
        <h2 class="section-title">Get In Touch</h2>
        <p class="section-subtitle">Have a recipe to share? Questions? We'd love to hear from you.</p>
        <div class="contact-grid">
            <div class="contact-card">
                <h3>📧 Email</h3>
                <p><a href="mailto:hello@soulcook.com">hello@soulcook.com</a></p>
            </div>
            <div class="contact-card">
                <h3>📱 Social</h3>
                <p>Instagram: @soulcook</p>
                <p>Twitter: @soulcook</p>
            </div>
            <div class="contact-card">
                <h3>📍 Location</h3>
                <p>Kitchen Studio<br>Foodie City, FC 12345</p>
            </div>
        </div>
    </section>

    {{-- NEWSLETTER SIGNUP --}}
    <section class="newsletter">
        <div class="newsletter-container">
            <h3>Join Our Newsletter</h3>
            <p>Get weekly recipes and cooking tips straight to your inbox.</p>
            <form class="newsletter-form" method="POST" action="#">
                @csrf
                <input type="email" class="newsletter-input" placeholder="Your email address" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h4>SoulCook</h4>
                <p>Sharing soulful recipes and cooking stories from around the world.</p>
            </div>
            <div class="footer-column">
                <h4>Quick Links</h4>
                <a href="/">Home</a>
                <a href="#recipes">Recipes</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-column">
                <h4>Follow Us</h4>
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">Pinterest</a>
                <a href="#">Twitter</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} SoulCook. All rights reserved. Made with ❤️ for food lovers.</p>
        </div>
    </footer>
</body>
</html>