@extends('layouts.app')

@section('content')
<style>
    /* Ultra Modern 2050 Details Page */
    .details-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 2rem 0 4rem;
        margin: -2rem -15px 3rem;
        position: relative;
        overflow: hidden;
    }

    .details-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.5;
    }

    .back-btn-modern {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .back-btn-modern:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateX(-5px);
        color: white;
    }

    /* Modern Image Slider */
    .image-slider-container {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        height: 600px;
        margin-bottom: 3rem;
        background: #000;
    }

    .slider-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .slider-track {
        display: flex;
        height: 100%;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slider-slide {
        min-width: 100%;
        height: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000;
    }

    .slider-slide img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .slider-slide img:active {
        transform: scale(0.98);
    }

    /* Image Lightbox */
    .image-lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        cursor: zoom-out;
    }

    .image-lightbox.active {
        display: flex;
    }

    .image-lightbox img {
        max-width: 95%;
        max-height: 95%;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.8);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .slider-nav:hover {
        background: white;
        transform: translateY(-50%) scale(1.1);
    }

    .slider-nav-prev { left: 20px; }
    .slider-nav-next { right: 20px; }

    .slider-indicators {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
    }

    .slider-indicator {
        width: 40px;
        height: 4px;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 2px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .slider-indicator.active {
        background: white;
        width: 60px;
    }

    /* Property Info Cards */
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
    }

    .info-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        transform: translateY(-5px);
    }

    .property-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .purpose-badge-large {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 1rem;
        background: #f8fafc;
        color: #475569;
        border: 2px solid #e2e8f0;
    }

    .price-section {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.5rem;
        margin: 1.5rem 0;
        border: 2px solid #e2e8f0;
    }

    .price-main-large {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin: 2rem 0;
    }

    .spec-item {
        background: #ffffff;
        padding: 1.5rem;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid #e2e8f0;
    }

    .spec-item:hover {
        border-color: #3b82f6;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
    }

    .spec-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .spec-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .spec-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 0.25rem;
    }

    .description-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        border: 2px solid #e2e8f0;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #3b82f6;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .owner-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        border: 2px solid #e2e8f0;
    }

    .owner-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .contact-form-modern {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    }

    .modern-textarea {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 15px;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .modern-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    .submit-btn-modern {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .submit-btn-modern:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    }

    .location-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        padding: 10px 20px;
        border-radius: 12px;
        color: #475569;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 2px solid #e2e8f0;
    }
</style>

<div class="details-hero">
    <div class="container position-relative" style="z-index: 1;">
        <a href="{{ route('properties.index') }}" class="back-btn-modern">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Listings
        </a>
    </div>
</div>

<div class="container" style="margin-top: -5rem; position: relative; z-index: 2;">
    {{-- Modern Image Slider --}}
    @if($property->images->count())
        <div class="image-slider-container">
            <div class="slider-wrapper">
                <div class="slider-track" id="sliderTrack">
                    @foreach($property->images as $index => $image)
                        <div class="slider-slide">
                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                 alt="{{ $property->title }}"
                                 onclick="openLightbox({{ $index }})">
                        </div>
                    @endforeach
                </div>
            </div>

            @if($property->images->count() > 1)
                <button class="slider-nav slider-nav-prev" onclick="changeSlide(-1)">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button class="slider-nav slider-nav-next" onclick="changeSlide(1)">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <div class="slider-indicators" id="sliderIndicators">
                    @foreach($property->images as $index => $image)
                        <div class="slider-indicator {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            {{-- Main Property Info --}}
            <div class="info-card">
                <div class="purpose-badge-large">
                    {{ $property->purpose === 'rent' ? '🔑 For Rent' : '🏷️ For Sale' }}
                </div>

                <h1 class="property-title">{{ $property->title }}</h1>

                <div class="location-badge">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $property->location }}
                </div>

                <div class="price-section">
                    <div style="font-size: 0.9rem; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">PRICE</div>
                    <div class="price-main-large">
                        {{ $property->price ? number_format($property->price) . ' TZS' : 'Contact for Price' }}
                    </div>
                    
                    @if($property->purpose === 'rent')
                        <div class="d-flex gap-2 mt-3">
                            @if($property->nightly_price)
                                <span class="badge" style="background: #f8fafc; color: #475569; font-weight: 600; padding: 8px 16px; font-size: 0.9rem; border: 2px solid #e2e8f0;">
                                    {{ number_format($property->nightly_price) }} TZS/night
                                </span>
                            @endif
                            @if($property->monthly_price)
                                <span class="badge" style="background: #f8fafc; color: #475569; font-weight: 600; padding: 8px 16px; font-size: 0.9rem; border: 2px solid #e2e8f0;">
                                    {{ number_format($property->monthly_price) }} TZS/month
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Specifications Grid --}}
                <div class="specs-grid">
                    @if($property->bedrooms)
                        <div class="spec-item">
                            <div class="spec-icon">🛏️</div>
                            <div class="spec-label">Bedrooms</div>
                            <div class="spec-value">{{ $property->bedrooms }}</div>
                        </div>
                    @endif

                    @if($property->bathrooms)
                        <div class="spec-item">
                            <div class="spec-icon">🚿</div>
                            <div class="spec-label">Bathrooms</div>
                            <div class="spec-value">{{ $property->bathrooms }}</div>
                        </div>
                    @endif

                    @if($property->area_sq_m)
                        <div class="spec-item">
                            <div class="spec-icon">📐</div>
                            <div class="spec-label">Area</div>
                            <div class="spec-value">{{ $property->area_sq_m }} m²</div>
                        </div>
                    @endif

                    @if($property->property_type)
                        <div class="spec-item">
                            <div class="spec-icon">🏠</div>
                            <div class="spec-label">Type</div>
                            <div class="spec-value">{{ ucfirst($property->property_type) }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            <div class="description-section">
                <h3 class="section-title">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                    Property Description
                </h3>
                <p style="color: #64748b; line-height: 1.8; font-size: 1.05rem;">
                    {{ $property->description }}
                </p>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Owner Info Card --}}
            <div class="owner-card mb-4">
                <h3 class="section-title">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Property Owner
                </h3>

                <div class="owner-avatar">
                    {{ strtoupper(substr($property->owner?->user?->name ?? 'U', 0, 1)) }}
                </div>

                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Name</div>
                    <div style="font-size: 1.2rem; font-weight: 700; color: #1e293b;">
                        {{ $property->owner?->user?->name ?? 'Unknown Owner' }}
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email</div>
                    <div style="font-size: 1rem; color: #475569; word-break: break-word;">
                        {{ $property->owner?->user?->email ?? 'No email available' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Phone</div>
                    <div style="font-size: 1.1rem; font-weight: 700; color: #1e293b;">
                        {{ $property->owner?->user?->phone_number ?? 'No phone available' }}
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="contact-form-modern">
                <h3 class="section-title">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Send Message
                </h3>

                <form method="POST" action="{{ route('inquiries.store') }}">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">

                    <div class="mb-3">
                        <label for="message" class="form-label" style="font-weight: 600; color: #475569; margin-bottom: 0.75rem;">Your Message</label>
                        <textarea name="message" 
                                  id="message" 
                                  rows="6" 
                                  class="form-control modern-textarea" 
                                  placeholder="Hi! I'm interested in this property. Please provide more details..."
                                  required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn submit-btn-modern w-100">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; margin-right: 8px; vertical-align: middle;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Send Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Image Slider JavaScript --}}
<script>
let currentSlide = 0;
const totalSlides = {{ $property->images->count() }};
const allImages = @json($property->images->pluck('image_path'));

function updateSlider() {
    const track = document.getElementById('sliderTrack');
    const indicators = document.querySelectorAll('.slider-indicator');
    
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
    
    indicators.forEach((indicator, index) => {
        if (index === currentSlide) {
            indicator.classList.add('active');
        } else {
            indicator.classList.remove('active');
        }
    });
}

function changeSlide(direction) {
    currentSlide += direction;
    
    if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
    } else if (currentSlide >= totalSlides) {
        currentSlide = 0;
    }
    
    updateSlider();
}

function goToSlide(index) {
    currentSlide = index;
    updateSlider();
}

// Image Lightbox Functions
function openLightbox(index) {
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const imagePath = allImages[index];
    
    lightboxImage.src = '/storage/' + imagePath;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('imageLightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Auto-slide every 5 seconds
@if($property->images->count() > 1)
setInterval(() => {
    changeSlide(1);
}, 5000);
@endif

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') changeSlide(-1);
    if (e.key === 'ArrowRight') changeSlide(1);
    if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection