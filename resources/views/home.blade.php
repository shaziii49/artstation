@extends('layouts.app_public')

@section('title', 'Atelier — Curated Art Supplies & Creative Tools')

@push('styles')
    <style>
        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 75vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 40px;
            background: linear-gradient(180deg, rgba(232, 222, 209, 0.3) 0%, rgba(250, 248, 245, 0) 100%);
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(155, 139, 126, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-content {
            max-width: 800px;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-family: 'Crimson Pro', serif;
            font-size: 72px;
            font-weight: 600;
            color: #3E3834;
            margin-bottom: 24px;
            letter-spacing: -1px;
            line-height: 1.1;
        }

        .hero-tagline {
            font-size: 20px;
            color: #6B6660;
            margin-bottom: 48px;
            line-height: 1.6;
            font-weight: 400;
        }

        .hero-cta {
            display: inline-flex;
            gap: 16px;
        }

        .cta-primary {
            padding: 16px 48px;
            background: #3E3834;
            color: #FAF8F5;
            border: 1px solid #3E3834;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .cta-primary:hover {
            background: transparent;
            color: #3E3834;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(62, 56, 52, 0.15);
        }

        .cta-secondary {
            padding: 16px 48px;
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .cta-secondary:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== FEATURED SECTION ===== */
        .featured-section {
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-subtitle {
            font-size: 13px;
            color: #9B8B7E;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .section-title {
            font-family: 'Crimson Pro', serif;
            font-size: 48px;
            color: #3E3834;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }

        .section-description {
            font-size: 18px;
            color: #6B6660;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ===== CATEGORY CARDS ===== */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-bottom: 100px;
        }

        .category-card {
            background: white;
            border: 1px solid rgba(62, 56, 52, 0.08);
            padding: 60px 40px;
            text-align: center;
            text-decoration: none;
            color: #3E3834;
            transition: all 0.4s ease;
            position: relative;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(180deg, rgba(232, 222, 209, 0.3) 0%, transparent 100%);
            transition: height 0.4s ease;
        }

        .category-card:hover::before {
            height: 100%;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(62, 56, 52, 0.12);
            border-color: rgba(155, 139, 126, 0.3);
        }

        .category-icon {
            font-size: 64px;
            margin-bottom: 28px;
            display: block;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.4s ease;
        }

        .category-card:hover .category-icon {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.1);
        }

        .category-name {
            font-family: 'Crimson Pro', serif;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .category-count {
            font-size: 14px;
            color: #9B8B7E;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        /* ===== ABOUT SECTION ===== */
        .about-section {
            background: white;
            padding: 100px 0;
            border-top: 1px solid rgba(62, 56, 52, 0.08);
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .about-text h2 {
            font-family: 'Crimson Pro', serif;
            font-size: 42px;
            color: #3E3834;
            margin-bottom: 28px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .about-text p {
            font-size: 16px;
            color: #6B6660;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .about-image {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, #E8DED1 0%, #D4C5B9 100%);
            border: 1px solid rgba(62, 56, 52, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9B8B7E;
            font-size: 18px;
            font-weight: 500;
        }

        /* ===== NEWSLETTER ===== */
        .newsletter-section {
            padding: 100px 40px;
            text-align: center;
        }

        .newsletter-box {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 70px 60px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .newsletter-box h2 {
            font-family: 'Crimson Pro', serif;
            font-size: 38px;
            color: #3E3834;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .newsletter-box p {
            font-size: 16px;
            color: #6B6660;
            margin-bottom: 36px;
            line-height: 1.7;
        }

        .newsletter-form {
            display: flex;
            gap: 12px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 16px 24px;
            border: 1px solid rgba(62, 56, 52, 0.15);
            background: #FAF8F5;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .newsletter-form input:focus {
            outline: none;
            border-color: #9B8B7E;
            background: white;
        }

        .newsletter-form button {
            padding: 16px 40px;
            background: #3E3834;
            color: #FAF8F5;
            border: 1px solid #3E3834;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
        }

        .newsletter-form button:hover {
            background: transparent;
            color: #3E3834;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero h1 { font-size: 56px; }
            .category-grid { grid-template-columns: repeat(2, 1fr); }
            .about-content { grid-template-columns: 1fr; gap: 50px; }
        }

        @media (max-width: 768px) {
            .hero { min-height: 60vh; padding: 80px 24px; }
            .hero h1 { font-size: 42px; }
            .hero-tagline { font-size: 18px; }
            .hero-cta { flex-direction: column; width: 100%; }
            .cta-primary, .cta-secondary { width: 100%; text-align: center; }
            .category-grid { grid-template-columns: 1fr; gap: 24px; }
            .section-title { font-size: 36px; }
            .newsletter-box { padding: 50px 30px; }
            .newsletter-form { flex-direction: column; }
        }
        .category-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            margin-bottom: 24px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
            filter: grayscale(20%);
        }

        .category-card:hover .category-image img {
            transform: scale(1.1);
            filter: grayscale(0%);
        }

        .about-image {
            width: 100%;
            height: 500px;
            border: 1px solid rgba(62, 56, 52, 0.08);
            overflow: hidden;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <h1>Crafted for Creators</h1>
            <p class="hero-tagline">Curated art supplies and creative tools for the modern artist. Discover quality materials that inspire your creative journey.</p>
            <div class="hero-cta">
                <a href="{{ route('home') }}?browse=true" class="cta-primary">Explore Collection</a>
                <a href="#about" class="cta-secondary">Our Story</a>
            </div>
        </div>
    </div>

    <!-- Featured Categories -->
    <div class="featured-section">
        <div class="section-header">
            <p class="section-subtitle">Browse by Category</p>
            <h2 class="section-title">Find Your Medium</h2>
            <p class="section-description">From traditional sketching to contemporary painting, discover premium supplies curated for every creative discipline.</p>
        </div>

        <div class="category-grid">
            @foreach($categories as $category)
                <a href="{{ route('home') }}?browse=true&category={{ $category->id }}" class="category-card">
                    <div class="category-image">
                        @if(str_contains(strtolower($category->name), 'sketch') || str_contains(strtolower($category->name), 'draw'))
                            <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=300&fit=crop" alt="Sketching">
                        @elseif(str_contains(strtolower($category->name), 'paint') || str_contains(strtolower($category->name), 'brush'))
                            <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=400&h=300&fit=crop" alt="Paints">
                        @elseif(str_contains(strtolower($category->name), 'canvas') || str_contains(strtolower($category->name), 'surface'))
                            <img src="https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=400&h=300&fit=crop" alt="Canvas">
                        @elseif(str_contains(strtolower($category->name), 'print') || str_contains(strtolower($category->name), 'poster'))
                            <img src="https://images.unsplash.com/photo-1508161773455-3ada8ed2bbec?w=400&h=300&fit=crop" alt="Art Prints">

                        @elseif(str_contains(strtolower($category->name), 'stationery'))
                            <img src="https://images.unsplash.com/photo-1517842645767-c639042777db?w=400&h=300&fit=crop" alt="Stationery">
                        @else
                            <img src="https://images.unsplash.com/photo-1452860606245-08befc0ff44b?w=400&h=300&fit=crop" alt="Art Supplies">
                        @endif
                    </div>
                    <h3 class="category-name">{{ $category->name }}</h3>
                    <p class="category-count">{{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}</p>
                </a>
            @endforeach
        </div>
    </div>

    <!-- About Section -->
    <div class="about-section" id="about">
        <div class="about-content">
            <div class="about-text">
                <h2>Curated with Care</h2>
                <p>At Atelier, we believe that great art begins with great materials. Each product in our collection is carefully selected for its quality, sustainability, and ability to inspire creativity.</p>
                <p>Whether you're a seasoned professional or just beginning your artistic journey, our curated selection ensures you have access to the finest tools to bring your vision to life.</p>
                <p>We partner with artisans and manufacturers who share our commitment to craftsmanship, creating a thoughtfully curated collection that supports your creative practice.</p>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1582561424760-0321d75e81fa?w=800&h=600" alt="Art Studio" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </div>

    <!-- Newsletter Section -->
    <div class="newsletter-section">
        <div class="newsletter-box">
            <h2>Stay Inspired</h2>
            <p>Join our community of creators. Receive curated tips, new product announcements, and exclusive offers delivered to your inbox.</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Newsletter signup is for demonstration only.');">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>
@endsection
