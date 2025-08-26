@extends('layouts.app')

@section('title', 'Contact - Brew & Bean')

@section('content')

    <!-- Contact Header -->
    <section class="contact-header">
        <div class="container">
            <h1>Get in Touch</h1>
            <p>We'd love to hear from you</p>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="contact-info">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>123 Coffee Street</p>
                    <p>Brew City, BC 12345</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p>(555) 123-4567</p>
                    <p>Mon-Fri: 7AM - 8PM</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p>hello@brewandbean.com</p>
                    <p>We'll respond within 24 hours</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Hours</h3>
                    <p>Monday - Friday: 7AM - 8PM</p>
                    <p>Saturday - Sunday: 8AM - 9PM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form and Map -->
    <section class="contact-main">
        <div class="container">
            <div class="contact-content">
                <div class="contact-form-section">
                    <h2>Send us a Message</h2>
                    <form class="contact-form" id="contactForm">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="feedback">Feedback</option>
                                <option value="reservation">Reservation</option>
                                <option value="catering">Catering</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Tell us how we can help you..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
                <div class="contact-map-section">
                    <h2>Find Us</h2>
                    <div class="map-container">
                        <div class="map-placeholder">
                            <i class="fas fa-map"></i>
                            <p>Interactive Map</p>
                            <p>123 Coffee Street, Brew City, BC</p>
                        </div>
                    </div>
                    <div class="map-info">
                        <h3>Getting Here</h3>
                        <p><strong>By Car:</strong> Free parking available in our lot</p>
                        <p><strong>By Bus:</strong> Routes 15, 22, and 45 stop nearby</p>
                        <p><strong>By Bike:</strong> Bike racks available in front</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Do you offer catering services?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We offer catering for events of all sizes. From office meetings to weddings, we can customize our menu to fit your needs. Contact us for a custom quote.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Can I make a reservation?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We accept reservations for groups of 6 or more. For smaller groups, we operate on a first-come, first-served basis. Call us to make a reservation.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Do you have gluten-free options?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely! We offer several gluten-free pastries and snacks. All our coffee and tea options are naturally gluten-free. Ask our staff for recommendations.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Can I bring my own cup?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We encourage bringing your own reusable cup. You'll receive a 10% discount on your drink when you do. We also sell our own branded reusable cups.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <h2>Stay Connected</h2>
            <p>Subscribe to our newsletter for updates, special offers, and coffee tips</p>
            <form class="newsletter-form" id="newsletterForm2">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </section>
@push('scripts')
<script src="{{ asset('js/contact.js') }}"></script>
@endsection
