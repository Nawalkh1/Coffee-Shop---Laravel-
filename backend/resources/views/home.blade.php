@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Experience the Perfect Brew</h1>
            <p class="hero-subtitle">Discover our handcrafted coffee and artisanal treats in a cozy, welcoming atmosphere</p>
            <div class="hero-buttons">
                <a href="{{ route('menu') }}" class="btn btn-primary">View Menu</a>
                <a href="{{ route('about') }}" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="coffee-cup">
                <div class="steam steam-1"></div>
                <div class="steam steam-2"></div>
                <div class="steam steam-3"></div>
            </div>
        </div>
    </section>

    <!-- Featured Section -->
    <section class="featured">
        <div class="container">
            <h2 class="section-title">Featured Drinks</h2>
            <div class="featured-carousel">
                <div class="carousel-container">
                    <div class="carousel-slide active">
                        <div class="featured-item">
                            <div class="item-image">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                            <h3>Signature Latte</h3>
                            <p>Our house blend with velvety steamed milk</p>
                            <span class="price">$4.50</span>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <div class="featured-item">
                            <div class="item-image">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <h3>Pour Over</h3>
                            <p>Single-origin beans, hand-brewed to perfection</p>
                            <span class="price">$3.75</span>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <div class="featured-item">
                            <div class="item-image">
                                <i class="fas fa-glass-whiskey"></i>
                            </div>
                            <h3>Cold Brew</h3>
                            <p>Smooth, rich, and refreshing 18-hour brew</p>
                            <span class="price">$4.25</span>
                        </div>
                    </div>
                </div>
                <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
                <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="about-preview">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Our Story</h2>
                    <p>Founded in 2020, Brew & Bean has been serving the finest coffee to our community. We source our beans from sustainable farms and roast them in small batches to ensure the perfect flavor profile.</p>
                    <a href="{{ route('about') }}" class="btn btn-outline">Read More</a>
                </div>
                <div class="about-image">
                    <div class="image-placeholder">
                        <i class="fas fa-store"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <h2>Stay Updated</h2>
            <p>Subscribe to our newsletter for special offers and coffee tips</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </section>
@endsection
