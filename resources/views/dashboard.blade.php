@extends('layouts.app')

@section('content')
<style>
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

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .welcome-section {
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), 
                    url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1400&h=500&fit=crop') center/cover;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        animation: fadeIn 0.8s ease-out;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.1));
        pointer-events: none;
    }

    .action-card {
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease-out;
    }

    .action-card:hover {
        border-color: rgba(59, 130, 246, 0.3);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
    }

    .icon-container {
        width: 80px;
        height: 80px;
        background: rgba(59, 130, 246, 0.08);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }

    .action-card:hover .icon-container {
        background: rgba(59, 130, 246, 0.15);
        transform: scale(1.05);
    }

    .btn-action {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }

    .btn-action:hover {
        background: rgba(59, 130, 246, 0.15);
        border-color: rgba(59, 130, 246, 0.4);
        color: #2563eb;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .feature-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        border-color: rgba(59, 130, 246, 0.2);
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.08);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }
</style>

<div class="container mx-auto px-4 py-8">
    {{-- Welcome Hero Section --}}
    <div class="welcome-section mb-8 shadow-xl">
        <div class="px-8 py-16 md:py-24 text-center position-relative" style="z-index: 1;">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
                Welcome, {{ Auth::user()->name }}! 👋
            </h1>
            <p class="text-xl md:text-2xl text-white mb-6" style="opacity: 0.95;">
                Your Gateway to Dream Properties & Investment Opportunities
            </p>
            <p class="text-lg text-white mx-auto" style="max-width: 800px; opacity: 0.9;">
                Discover, Buy, Rent, and Invest in properties with ease. Whether you're looking for your dream home, 
                an investment property, or land for your next venture - we've got you covered.
            </p>
        </div>
    </div>

    {{-- Main Action Cards --}}
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        {{-- Browse Properties --}}
        <div class="action-card text-center delay-100">
            <div class="icon-container">
                <svg width="40" height="40" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Browse Properties</h3>
            <p class="text-gray-600 mb-6">
                Find your perfect home, investment property, or land
            </p>
            <a href="{{ route('properties.index') }}" class="btn-action">
                Explore Now →
            </a>
        </div>

        {{-- Become an Agent --}}
        @if(Auth::user()->role !== 'agent' && Auth::user()->role !== 'admin')
        <div class="action-card text-center delay-200">
            <div class="icon-container">
                <svg width="40" height="40" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Become an Agent</h3>
            <p class="text-gray-600 mb-6">
                Help others find properties and earn commissions
            </p>
            <a href="{{ route('agent.register') }}" class="btn-action">
                Get Started →
            </a>
        </div>
        @endif

        {{-- List Your Property --}}
        @if(Auth::user()->role === 'owner')
        <div class="action-card text-center delay-300">
            <div class="icon-container">
                <svg width="40" height="40" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Add Property</h3>
            <p class="text-gray-600 mb-6">
                Own property or land? List it and reach buyers
            </p>
            <a href="{{ route('properties.create') }}" class="btn-action">
                List Now →
            </a>
        </div>
        @else
        <div class="action-card text-center delay-300">
            <div class="icon-container">
                <svg width="40" height="40" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">List Your Property</h3>
            <p class="text-gray-600 mb-6">
                Own property or land? List it and reach buyers
            </p>
            <a href="{{ route('owner.register') }}" class="btn-action">
                Register as Owner →
            </a>
        </div>
        @endif
    </div>

    {{-- Platform Features --}}
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-8">
        <div class="px-8 py-6" style="background: rgba(59, 130, 246, 0.03); border-bottom: 1px solid rgba(59, 130, 246, 0.1);">
            <h2 class="text-2xl font-bold text-gray-800">
                <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Platform Features
            </h2>
        </div>
        <div class="p-8">
            <div class="grid md:grid-cols-3 gap-6">
                {{-- Rent Homes --}}
                <div class="feature-card">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg width="24" height="24" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2">Rent Homes</h4>
                            <p class="text-sm text-gray-600">
                                Find comfortable homes for short or long-term stays
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Buy Properties --}}
                <div class="feature-card">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg width="24" height="24" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2">Buy Properties</h4>
                            <p class="text-sm text-gray-600">
                                Invest in residential or commercial properties
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rent Land --}}
                <div class="feature-card">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg width="24" height="24" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2">Rent Land</h4>
                            <p class="text-sm text-gray-600">
                                Need space for business or agriculture? Rent land
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  {{-- Quick Stats --}}
@if(Auth::user()->role === 'owner')
@php
    $ownerProperties = Auth::user()->ownerProfile?->properties ?? collect();
@endphp
<div class="bg-white rounded-3xl shadow-lg overflow-hidden">
    <div class="px-8 py-6" style="background: rgba(59, 130, 246, 0.03); border-bottom: 1px solid rgba(59, 130, 246, 0.1);">
        <h2 class="text-2xl font-bold text-gray-800">
            <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 12px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            Your Statistics
        </h2>
    </div>
    <div class="p-8">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $ownerProperties->count() }}</div>
                <div class="stat-label">Total Properties</div>
            </div>
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $ownerProperties->where('status', 'approved')->count() }}</div>
                <div class="stat-label">Approved Listings</div>
            </div>
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $ownerProperties->where('status', 'pending')->count() }}</div>
                <div class="stat-label">Pending Review</div>
            </div>
        </div>
    </div>
</div>
@endif


    {{-- Quick Actions for Non-owners --}}
    @if(Auth::user()->role !== 'owner')
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
        <div class="px-8 py-6" style="background: rgba(59, 130, 246, 0.03); border-bottom: 1px solid rgba(59, 130, 246, 0.1);">
            <h2 class="text-2xl font-bold text-gray-800">
                <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Get Started
            </h2>
        </div>
        <div class="p-8">
            <div class="grid md:grid-cols-2 gap-6">
                @if(Auth::user()->role !== 'owner')
                <div class="feature-card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
                            <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Register as Owner</h4>
                    <p class="text-gray-600 mb-4">List your properties for rent or sale and start earning</p>
                    <a href="{{ route('owner.register') }}" class="btn-action">
                        Register Now →
                    </a>
                </div>
                @endif

                @if(Auth::user()->role !== 'agent')
                <div class="feature-card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
                            <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Register as Agent</h4>
                    <p class="text-gray-600 mb-4">Help clients find properties and earn commissions</p>
                    <a href="{{ route('agent.register') }}" class="btn-action">
                        Register Now →
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
{{-- Application-wide Statistics --}}
@php
    use App\Models\User;
    use App\Models\Property;

    $totalClients = User::where('role', 'user')->count();
    $totalAgents = User::where('role', 'agent')->count();
    $totalOwners = User::where('role', 'owner')->count();
    $totalProperties = Property::count();
@endphp

<div class="bg-white rounded-3xl shadow-lg overflow-hidden mt-12">
    <div class="px-8 py-6" style="background: rgba(59, 130, 246, 0.03); border-bottom: 1px solid rgba(59, 130, 246, 0.1);">
        <h2 class="text-2xl font-bold text-gray-800">
            <svg width="28" height="28" fill="none" stroke="#3b82f6" viewBox="0 0 24 24" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 12px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Application-wide Statistics
        </h2>
    </div>
    <div class="p-8">
        <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $totalClients }}</div>
                <div class="stat-label">Total Clients</div>
            </div>
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $totalAgents }}</div>
                <div class="stat-label">Total Agents</div>
            </div>
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $totalOwners }}</div>
                <div class="stat-label">Total Owners</div>
            </div>
            <div class="text-center p-6 rounded-2xl" style="background: rgba(59, 130, 246, 0.04);">
                <div class="stat-number">{{ $totalProperties }}</div>
                <div class="stat-label">Total Properties</div>
            </div>
        </div>
    </div>
</div>

@endsection