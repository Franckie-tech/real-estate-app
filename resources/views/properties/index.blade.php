@extends('layouts.app')

@section('content')
<style>
    /* Modern 2050 Styling */
    .modern-filter-container {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), 
                    url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&h=400&fit=crop') center/cover;
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .modern-filter-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 51, 234, 0.1));
        pointer-events: none;
    }

    .filter-title {
        color: white;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 1;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    }

    .modern-input, .modern-select {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
    }

    .modern-input:focus, .modern-select:focus {
        background: white;
        border-color: #a78bfa;
        box-shadow: 0 0 0 4px rgba(167, 139, 250, 0.1);
        outline: none;
        transform: translateY(-2px);
    }

    .modern-input::placeholder {
        color: #94a3b8;
    }

    .filter-btn {
        background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        position: relative;
        z-index: 1;
    }

    .filter-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
    }

    .property-card {
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e5e7eb;
        background: white;
        height: 100%;
    }

    .property-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    .property-image-container {
        position: relative;
        overflow: hidden;
        height: 240px;
    }

    .property-image-container img {
        transition: transform 0.6s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .property-card:hover .property-image-container img {
        transform: scale(1.08);
    }

    .purpose-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .purpose-rent { color: #10b981; }
    .purpose-buy { color: #3b82f6; }

    .action-btn-modern {
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-view {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        color: white;
    }

    .btn-book {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .btn-book:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-visit {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .btn-visit:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-whatsapp {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
    }

    .btn-whatsapp:hover {
        background: linear-gradient(135deg, #0891b2, #0e7490);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(6, 182, 212, 0.3);
        color: white;
    }

    .price-tag {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 16px;
    }

    .price-main {
        font-size: 1.6rem;
        font-weight: 700;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .property-details-modern {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        padding: 12px 0;
        border-top: 1px solid #f3f4f6;
        border-bottom: 1px solid #f3f4f6;
        margin: 12px 0;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 500;
    }

    .card-footer-modern {
        background: linear-gradient(180deg, #fafafa, #f5f5f5);
        padding: 12px 20px;
        font-size: 0.85rem;
        color: #64748b;
    }

    .no-properties {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 20px;
    }

    .no-properties-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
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

    .property-card {
        animation: fadeInUp 0.6s ease-out;
    }

    .property-card:nth-child(2) { animation-delay: 0.1s; }
    .property-card:nth-child(3) { animation-delay: 0.2s; }
</style>

<div class="container">
    {{-- MODERN FILTER SECTION --}}
    <div class="modern-filter-container">
        <div class="filter-title">
            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            Find Your Dream Property
        </div>

        <form method="GET" action="{{ route('properties.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <select name="purpose" class="form-control modern-select">
                        <option value="">Purpose</option>
                        <option value="rent" {{ request('purpose') == 'rent' ? 'selected' : '' }}>For Rent</option>
                        <option value="buy" {{ request('purpose') == 'buy' ? 'selected' : '' }}>For Sale</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="text" name="location" class="form-control modern-input" placeholder=" Location (e.g., Dar es Salaam)" value="{{ request('location') }}">
                </div>

                <div class="col-md-4">
                    <select name="property_type" class="form-control modern-select">
                        <option value=""> Property Type</option>
                        <option value="house" {{ request('property_type') == 'house' ? 'selected' : '' }}>House</option>
                        <option value="land" {{ request('property_type') == 'land' ? 'selected' : '' }}>Land</option>
                        <option value="commercial" {{ request('property_type') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="number" name="min_price" class="form-control modern-input" placeholder=" Min Price (TZS)" value="{{ request('min_price') }}">
                </div>

                <div class="col-md-3">
                    <input type="number" name="max_price" class="form-control modern-input" placeholder=" Max Price (TZS)" value="{{ request('max_price') }}">
                </div>

                <div class="col-md-3">
                    <input type="number" name="bedrooms" class="form-control modern-input" placeholder=" Min Bedrooms" value="{{ request('bedrooms') }}">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn filter-btn w-100">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; margin-right: 8px; vertical-align: middle;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Properties
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success" style="border-radius: 16px; border-left: 4px solid #10b981;">
            {{ session('success') }}
        </div>
    @endif

    {{-- PROPERTY LIST --}}
    @if($properties->isEmpty())
        <div class="no-properties">
            <div class="no-properties-icon">🏘️</div>
            <h3 style="color: #64748b; margin-bottom: 8px;">No Properties Found</h3>
            <p style="color: #94a3b8;">Try adjusting your search filters to find more properties</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-md-4">
                    <div class="card property-card border-0">
                        {{-- Property Image --}}
                        <div class="property-image-container">
                            @if($property->images->first())
                                <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}">
                            @else
                                <div class="bg-gradient d-flex align-items-center justify-content-center" style="height: 240px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <span class="text-white" style="font-size: 3rem;">🏡</span>
                                </div>
                            @endif
                            
                            <div class="purpose-badge purpose-{{ $property->purpose }}">
                                {{ $property->purpose === 'rent' ? '🔑 For Rent' : '🏷️ For Sale' }}
                            </div>
                        </div>

                        <div class="card-body p-4">
                            {{-- Title --}}
                            <h5 class="card-title fw-bold mb-2" style="color: #1e293b; font-size: 1.15rem;">
                                {{ $property->title }}
                            </h5>

                            {{-- Description --}}
                            <p class="text-muted mb-3" style="font-size: 0.9rem; line-height: 1.5;">
                                {{ Str::limit($property->description, 75) }}
                            </p>
                            
                            {{-- Location --}}
                            <div class="mb-3" style="color: #64748b; font-size: 0.9rem; display: flex; align-items: center; gap: 6px;">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $property->location }}
                            </div>
                            
                            {{-- Price --}}
                            <div class="price-tag">
                                <div class="price-main">
                                    {{ $property->price ? number_format($property->price) . ' TZS' : 'Contact for Price' }}
                                </div>
                                
                                @if($property->purpose === 'rent')
                                    <div class="d-flex gap-2 mt-2">
                                        @if($property->nightly_price)
                                            <span class="badge" style="background: #dbeafe; color: #1e40af; font-weight: 600;">
                                                {{ number_format($property->nightly_price) }} TZS/night
                                            </span>
                                        @endif
                                        @if($property->monthly_price)
                                            <span class="badge" style="background: #dcfce7; color: #166534; font-weight: 600;">
                                                {{ number_format($property->monthly_price) }} TZS/month
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Property Details --}}
                            <div class="property-details-modern">
                                @if($property->area_sq_m)
                                    <div class="detail-item">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                        </svg>
                                        {{ $property->area_sq_m }} m²
                                    </div>
                                @endif
                                @if($property->bedrooms)
                                    <div class="detail-item">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                        </svg>
                                        {{ $property->bedrooms }} Beds
                                    </div>
                                @endif
                                @if($property->property_type)
                                    <div class="detail-item">
                                        {{ ucfirst($property->property_type) }}
                                    </div>
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-grid gap-2 mt-3">
                                <a href="{{ route('properties.show', $property) }}" class="btn action-btn-modern btn-view">
                                    View Details
                                </a>

                                @auth
                                    @if($property->purpose === 'rent' && auth()->id() !== $property->owner_id)
                                        <button type="button" class="btn action-btn-modern btn-book" data-bs-toggle="modal" data-bs-target="#bookingModal{{ $property->id }}">
                                            Book Now
                                        </button>
                                    @endif

                                    @if(auth()->id() !== $property->owner_id)
                                        <button type="button" class="btn action-btn-modern btn-visit" data-bs-toggle="modal" data-bs-target="#visitModal{{ $property->id }}">
                                            Schedule Visit
                                        </button>
                                    @endif

                                    @if(auth()->id() !== $property->owner_id && $property->owner && $property->owner->phone_number)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->owner->phone_number) }}?text=Hi!%20I'm%20interested%20in%20your%20property:%0A%0A📍%20{{ urlencode($property->title) }}%0A💰%20{{ urlencode(number_format($property->price) . ' TZS') }}%0A📌%20{{ urlencode($property->location) }}%0A%0AI'd%20like%20more%20information." target="_blank" class="btn action-btn-modern btn-whatsapp">
                                            💬 WhatsApp Owner
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('show.login') }}" class="btn action-btn-modern" style="background: linear-gradient(135deg, #64748b, #475569); color: white;">
                                        Login to Book or Contact
                                    </a>
                                @endauth
                            </div>
                        </div>

                        @if($property->owner)
                            <div class="card-footer-modern border-0">
                                Listed by <strong style="color: #3b82f6;">{{ $property->owner->name }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- MODALS (unchanged) --}}
                @auth
                    @if($property->purpose === 'rent' && auth()->id() !== $property->owner_id)
                        <div class="modal fade" id="bookingModal{{ $property->id }}" tabindex="-1" aria-labelledby="bookingModalLabel{{ $property->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none;">
                                        <h5 class="modal-title" id="bookingModalLabel{{ $property->id }}">
                                             Book: {{ $property->title }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('bookings.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="property_id" value="{{ $property->id }}">
                                            
                                            @if($property->nightly_price && $property->monthly_price)
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Booking Type</label>
                                                    <div class="btn-group w-100" role="group">
                                                        <input type="radio" class="btn-check" name="booking_type" id="nightly{{ $property->id }}" value="nightly" checked>
                                                        <label class="btn btn-outline-primary" for="nightly{{ $property->id }}" style="border-radius: 12px 0 0 12px;">
                                                             Nightly ({{ number_format($property->nightly_price) }} TZS/night)
                                                        </label>
                                                        
                                                        <input type="radio" class="btn-check" name="booking_type" id="monthly{{ $property->id }}" value="monthly">
                                                        <label class="btn btn-outline-primary" for="monthly{{ $property->id }}" style="border-radius: 0 12px 12px 0;">
                                                             Monthly ({{ number_format($property->monthly_price) }} TZS/month)
                                                        </label>
                                                    </div>
                                                </div>
                                            @elseif($property->nightly_price)
                                                <input type="hidden" name="booking_type" value="nightly">
                                                <div class="alert alert-info" style="border-radius: 12px;">
                                                    Nightly Rate: <strong>{{ number_format($property->nightly_price) }} TZS/night</strong>
                                                </div>
                                            @elseif($property->monthly_price)
                                                <input type="hidden" name="booking_type" value="monthly">
                                                <div class="alert alert-info" style="border-radius: 12px;">
                                                     Monthly Rate: <strong>{{ number_format($property->monthly_price) }} TZS/month</strong>
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <label for="start_date{{ $property->id }}" class="form-label fw-bold">
                                                     Check-in Date
                                                </label>
                                                <input type="date" class="form-control modern-input" id="start_date{{ $property->id }}" name="start_date" min="{{ date('Y-m-d') }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="end_date{{ $property->id }}" class="form-label fw-bold">
                                                     Check-out Date
                                                </label>
                                                <input type="date" class="form-control modern-input" id="end_date{{ $property->id }}" name="end_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                            </div>

                                            <div id="pricePreview{{ $property->id }}" class="alert alert-success d-none" style="border-radius: 12px;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>Duration:</strong> <span id="durationText{{ $property->id }}"></span>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="small text-muted">Total Price</div>
                                                        <div class="h4 mb-0 text-success">
                                                            <span id="totalPrice{{ $property->id }}">0</span> TZS
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0" style="background: #f9fafb;">
                                            <button type="button" class="btn" style="border-radius: 12px; padding: 10px 24px;" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success" style="border-radius: 12px; padding: 10px 24px;">
                                                 Request Booking
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(auth()->id() !== $property->owner_id)
                        <div class="modal fade" id="visitModal{{ $property->id }}" tabindex="-1" aria-labelledby="visitModalLabel{{ $property->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none;">
                                        <h5 class="modal-title" id="visitModalLabel{{ $property->id }}">
                                             Schedule Visit: {{ $property->title }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('visits.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="property_id" value="{{ $property->id }}">
                                            
                                            <div class="alert alert-info" style="border-radius: 12px;">
                                                <strong> Note:</strong> Your visit request will be sent to the property owner for approval.
                                            </div>

                                            <div class="mb-3">
                                                <label for="visit_date{{ $property->id }}" class="form-label fw-bold">
                                                     Preferred Visit Date
                                                </label>
                                                <input type="date" class="form-control modern-input" id="visit_date{{ $property->id }}" name="visit_date" min="{{ date('Y-m-d') }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="visit_time{{ $property->id }}" class="form-label fw-bold">
                                                     Preferred Time (Optional)
                                                </label>
                                                <input type="time" class="form-control modern-input" id="visit_time{{ $property->id }}" name="visit_time">
                                                <small class="text-muted">Leave blank if flexible with timing</small>
                                            </div>

                                            <div class="mb-3">
                                                <label for="visit_message{{ $property->id }}" class="form-label fw-bold">
                                                    💬 Message (Optional)
                                                </label>
                                                <textarea class="form-control modern-input" id="visit_message{{ $property->id }}" name="message" rows="3" placeholder="Add any specific questions or requirements..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0" style="background: #f9fafb;">
                                            <button type="button" class="btn" style="border-radius: 12px; padding: 10px 24px;" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-warning" style="border-radius: 12px; padding: 10px 24px; color: white;">
                                                 Request Visit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $properties->links() }}
        </div>
    @endif
</div>

{{-- JavaScript for Price Calculation --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    @foreach($properties as $property)
        @if($property->purpose === 'rent' && auth()->check() && auth()->id() !== $property->owner_id)
            setupBookingCalculator{{ $property->id }}();
        @endif
    @endforeach
});

@foreach($properties as $property)
    @if($property->purpose === 'rent' && auth()->check() && auth()->id() !== $property->owner_id)
    function setupBookingCalculator{{ $property->id }}() {
        const startDateInput = document.getElementById('start_date{{ $property->id }}');
        const endDateInput = document.getElementById('end_date{{ $property->id }}');
        const nightlyRadio = document.getElementById('nightly{{ $property->id }}');
        const monthlyRadio = document.getElementById('monthly{{ $property->id }}');
        const pricePreview = document.getElementById('pricePreview{{ $property->id }}');
        const totalPriceSpan = document.getElementById('totalPrice{{ $property->id }}');
        const durationText = document.getElementById('durationText{{ $property->id }}');

        const nightlyPrice = {{ $property->nightly_price ?? 0 }};
        const monthlyPrice = {{ $property->monthly_price ?? 0 }};

        function calculatePrice() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);

            if (startDate && endDate && endDate > startDate) {
                const nights = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
                let total = 0;
                let duration = '';

                if (monthlyRadio && monthlyRadio.checked) {
                    total = monthlyPrice;
                    duration = '1 month booking';
                } else {
                    total = nights * nightlyPrice;
                    duration = nights + ' night' + (nights > 1 ? 's' : '');
                }

                totalPriceSpan.textContent = total.toLocaleString('en-US');
                durationText.textContent = duration;
                pricePreview.classList.remove('d-none');
            } else {
                pricePreview.classList.add('d-none');
            }
        }

        startDateInput.addEventListener('change', calculatePrice);
        endDateInput.addEventListener('change', calculatePrice);
        
        if (nightlyRadio) nightlyRadio.addEventListener('change', calculatePrice);
        if (monthlyRadio) monthlyRadio.addEventListener('change', calculatePrice);

        startDateInput.addEventListener('change', function() {
            const minEndDate = new Date(this.value);
            minEndDate.setDate(minEndDate.getDate() + 1);
            endDateInput.min = minEndDate.toISOString().split('T')[0];
        });
    }
    @endif
@endforeach
</script>
@endpush
@endsection