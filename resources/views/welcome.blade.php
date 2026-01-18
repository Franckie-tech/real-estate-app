@extends('layouts.app')

@section('content')
<style>
    /* Hero Section Styles */
    .hero-section {
        position: relative;
        min-height: 90vh;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 60px 0;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(102, 126, 234, 0.1);
        animation: pulseOverlay 3s ease-in-out infinite;
    }

    @keyframes pulseOverlay {
        0%, 100% { opacity: 0.1; }
        50% { opacity: 0.2; }
    }

    @keyframes moveBackground {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        animation: fadeInUp 1s ease-out;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        font-weight: 300;
        margin-bottom: 2rem;
        opacity: 0.95;
        animation: fadeInUp 1s ease-out 0.2s both;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease-out 0.4s both;
    }

    .btn-hero {
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-hero-primary {
        background: white;
        color: #667eea;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(0,0,0,0.3);
        color: #667eea;
    }

    .btn-hero-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-hero-secondary:hover {
        background: white;
        color: #667eea;
        transform: translateY(-3px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Features Section */
    .features-section {
        padding: 100px 0;
        background: #f8f9fa;
    }

    .section-title {
        text-align: center;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2d3748;
    }

    .section-subtitle {
        text-align: center;
        font-size: 1.2rem;
        color: #718096;
        margin-bottom: 4rem;
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        height: 100%;
        border: 2px solid transparent;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        border-color: #667eea;
    }

    .feature-icon {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
        display: inline-block;
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2d3748;
    }

    .feature-description {
        color: #718096;
        line-height: 1.7;
    }

    /* Stats Section */
    .stats-section {
        padding: 80px 0;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), 
                    url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
        position: relative;
    }
    
    .stats-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(102, 126, 234, 0.15);
    }

    .stat-card {
        text-align: center;
        padding: 2rem;
    }

    .stat-number {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        display: block;
    }

    .stat-label {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    /* CTA Section */
    .cta-section {
        padding: 100px 0;
        background: white;
        text-align: center;
    }

    .cta-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2d3748;
    }

    .cta-text {
        font-size: 1.2rem;
        color: #718096;
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Property Types Section */
    .property-types-section {
        padding: 100px 0;
        background: linear-gradient(to bottom, #f8f9fa 0%, white 100%);
    }

    .property-type-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        height: 300px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .property-type-card:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .property-type-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.7) 100%);
        display: flex;
        align-items: flex-end;
        padding: 2rem;
        color: white;
    }

    .property-type-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }

    .property-type-1 { 
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
        background-size: cover;
        background-position: center;
    }
    .property-type-2 { 
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
        background-size: cover;
        background-position: center;
    }
    .property-type-3 { 
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
        background-size: cover;
        background-position: center;
    }
    .property-type-4 { 
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
        background-size: cover;
        background-position: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        .hero-subtitle {
            font-size: 1.2rem;
        }
        .section-title {
            font-size: 2rem;
        }
        .cta-title {
            font-size: 2rem;
        }
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title"> Find Your Dream Home in Tanzania</h1>
            <p class="hero-subtitle">Discover, rent, and buy the perfect property with Makazi - Your trusted real estate partner</p>
            <div class="hero-buttons">
                @guest
                    <a href="{{ route('show.register') }}" class="btn-hero btn-hero-primary">
                         Browse Properties
                    </a>
                    <a href="{{ route('show.register') }}" class="btn-hero btn-hero-secondary">
                         Get Started Free
                    </a>
                @else
                    <a href="{{ route('properties.index') }}" class="btn-hero btn-hero-primary">
                         Browse Properties
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-secondary">
                         Go to Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <h2 class="section-title">Why Choose Makazi?</h2>
        <p class="section-subtitle">Everything you need to find and manage your perfect property</p>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3 class="feature-title">Easy Property Search</h3>
                    <p class="feature-description">
                        Advanced filters to find exactly what you're looking for. Search by location, price, property type, and more.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🏠</div>
                    <h3 class="feature-title">Verified Listings</h3>
                    <p class="feature-description">
                        All properties are verified and approved. Deal directly with property owners and certified agents.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">Instant Booking</h3>
                    <p class="feature-description">
                        Book property visits and rentals instantly. Connect with owners via WhatsApp or schedule viewings.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3 class="feature-title">Transparent Pricing</h3>
                    <p class="feature-description">
                        No hidden fees. See exactly what you're paying for with clear pricing on all properties.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <h3 class="feature-title">Trusted Platform</h3>
                    <p class="feature-description">
                        Join thousands of satisfied users. Our platform ensures secure and reliable property transactions.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Quick & Easy</h3>
                    <p class="feature-description">
                        List your property in minutes or find your dream home in seconds. Simple, fast, and efficient.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Property Types Section -->
<div class="property-types-section">
    <div class="container">
        <h2 class="section-title">Explore Property Types</h2>
        <p class="section-subtitle">Find the perfect property that matches your needs</p>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                @guest
                    <a href="{{ route('show.register') }}" style="text-decoration: none;">
                @else
                    <a href="{{ route('properties.index', ['property_type' => 'house']) }}" style="text-decoration: none;">
                @endguest
                    <div class="property-type-card property-type-1">
                        <div class="property-type-overlay">
                            <h3 class="property-type-title"> Houses</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-3">
                @guest
                    <a href="{{ route('show.register') }}" style="text-decoration: none;">
                @else
                    <a href="{{ route('properties.index', ['property_type' => 'apartment']) }}" style="text-decoration: none;">
                @endguest
                    <div class="property-type-card property-type-2">
                        <div class="property-type-overlay">
                            <h3 class="property-type-title"> Apartments</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-3">
                @guest
                    <a href="{{ route('show.register') }}" style="text-decoration: none;">
                @else
                    <a href="{{ route('properties.index', ['property_type' => 'land']) }}" style="text-decoration: none;">
                @endguest
                    <div class="property-type-card property-type-3">
                        <div class="property-type-overlay">
                            <h3 class="property-type-title"> Land</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-3">
                @guest
                    <a href="{{ route('show.register') }}" style="text-decoration: none;">
                @else
                    <a href="{{ route('properties.index', ['property_type' => 'commercial']) }}" style="text-decoration: none;">
                @endguest
                    <div class="property-type-card property-type-4">
                        <div class="property-type-overlay">
                            <h3 class="property-type-title"> Commercial</h3>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Properties Listed</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number">1000+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Locations</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Support Available</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Find Your Perfect Home?</h2>
        <p class="cta-text">
            Join Makazi today and discover thousands of verified properties across Tanzania. 
            Whether you're looking to rent, buy, or list your property, we've got you covered.
        </p>
        <div class="hero-buttons">
            @guest
                <a href="{{ route('show.register') }}" class="btn-hero btn-hero-primary">
                     Create Free Account
                </a>
                <a href="{{ route('show.register') }}" class="btn-hero btn-hero-secondary" style="color: #667eea; border-color: #667eea;">
                     View Properties
                </a>
            @else
                <a href="{{ route('properties.create') }}" class="btn-hero btn-hero-primary">
                     List Your Property
                </a>
                <a href="{{ route('properties.index') }}" class="btn-hero btn-hero-secondary" style="color: #667eea; border-color: #667eea;">
                     View Properties
                </a>
            @endguest
        </div>
    </div>
</div>

@endsection