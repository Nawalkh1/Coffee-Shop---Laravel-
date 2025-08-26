{{-- resources/views/about.blade.php --}}
@extends('layouts.app')

@section('title', 'About - Brew & Bean')

@section('content')

    <!-- About Header -->
    <section class="about-header">
        <div class="container">
            <h1>Our Story</h1>
            <p>Discover the passion behind every cup</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="our-story">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2>The Brew & Bean Journey</h2>
                    <p>Founded in 2020 by coffee enthusiasts Sarah and Michael Chen, Brew & Bean began as a dream to create a community space where people could enjoy exceptional coffee in a warm, welcoming atmosphere.</p>
                    <p>What started as a small coffee cart in the local farmers market has grown into a beloved neighborhood coffee shop, serving the finest artisanal coffee and creating lasting connections with our community.</p>
                    <p>Our commitment to quality extends beyond just the coffee. We believe in sustainable sourcing, supporting local farmers, and creating an environment where everyone feels at home.</p>
                </div>
                <div class="story-image">
                    <div class="image-placeholder">
                        <i class="fas fa-store"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="our-values">
        <div class="container">
            <h2 class="section-title">Our Values</h2>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-leaf"></i></div>
                    <h3>Sustainability</h3>
                    <p>We source our beans from sustainable farms and use eco-friendly packaging to minimize our environmental impact.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-heart"></i></div>
                    <h3>Community</h3>
                    <p>We're more than just a coffee shop - we're a gathering place for friends, families, and neighbors to connect.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-award"></i></div>
                    <h3>Quality</h3>
                    <p>Every cup is crafted with care, using only the finest ingredients and traditional brewing methods.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Integrity</h3>
                    <p>We believe in fair trade practices and building honest relationships with our suppliers and customers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Process -->
    <section class="our-process">
        <div class="container">
            <h2 class="section-title">From Bean to Cup</h2>
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Sourcing</h3>
                        <p>We carefully select beans from sustainable farms around the world, ensuring fair compensation for farmers.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Roasting</h3>
                        <p>Our master roaster carefully monitors each batch, bringing out the unique flavors of every origin.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Brewing</h3>
                        <p>We use traditional brewing methods and modern techniques to create the perfect cup every time.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Serving</h3>
                        <p>Every drink is served with a smile, creating moments of joy and connection for our customers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="our-team">
        <div class="container">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image"><i class="fas fa-user"></i></div>
                    <h3>Sarah Chen</h3>
                    <p class="member-role">Co-Founder & Coffee Director</p>
                    <p>Sarah's passion for coffee began during her travels through South America. She brings her expertise in coffee sourcing and brewing to every aspect of Brew & Bean.</p>
                </div>
                <div class="team-member">
                    <div class="member-image"><i class="fas fa-user"></i></div>
                    <h3>Michael Chen</h3>
                    <p class="member-role">Co-Founder & Operations</p>
                    <p>Michael handles the business operations and ensures that every customer has an exceptional experience at Brew & Bean.</p>
                </div>
                <div class="team-member">
                    <div class="member-image"><i class="fas fa-user"></i></div>
                    <h3>Emma Rodriguez</h3>
                    <p class="member-role">Head Barista</p>
                    <p>Emma has been crafting perfect drinks for over 8 years. Her attention to detail and friendly personality make her a favorite among our regular customers.</p>
                </div>
                <div class="team-member">
                    <div class="member-image"><i class="fas fa-user"></i></div>
                    <h3>David Kim</h3>
                    <p class="member-role">Master Roaster</p>
                    <p>David's expertise in coffee roasting brings out the unique characteristics of each bean, creating our signature flavor profiles.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Coffee Origins -->
    <section class="coffee-origins">
        <div class="container">
            <h2 class="section-title">Our Coffee Origins</h2>
            <div class="origins-grid">
                <div class="origin-item">
                    <div class="origin-image"><i class="fas fa-mountain"></i></div>
                    <h3>Colombia</h3>
                    <p>High-altitude beans with bright acidity and notes of caramel and citrus.</p>
                </div>
                <div class="origin-item">
                    <div class="origin-image"><i class="fas fa-sun"></i></div>
                    <h3>Ethiopia</h3>
                    <p>Single-origin beans featuring floral aromas and fruity undertones.</p>
                </div>
                <div class="origin-item">
                    <div class="origin-image"><i class="fas fa-tree"></i></div>
                    <h3>Guatemala</h3>
                    <p>Volcanic soil produces beans with rich body and chocolate notes.</p>
                </div>
                <div class="origin-item">
                    <div class="origin-image"><i class="fas fa-leaf"></i></div>
                    <h3>Brazil</h3>
                    <p>Smooth, nutty flavors perfect for our house blend.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="about-cta">
        <div class="container">
            <h2>Join Our Coffee Community</h2>
            <p>Experience the difference that passion, quality, and community make in every cup.</p>
            <div class="cta-buttons">
                <a href="{{ route('menu') }}" class="btn btn-primary">View Our Menu</a>
                <a href="{{ route('contact') }}" class="btn btn-secondary">Visit Us</a>
            </div>
        </div>
    </section>

@endsection
