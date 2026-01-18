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
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .animate-slideInLeft {
        animation: slideInLeft 0.6s ease-out forwards;
    }
    
    .animate-scaleIn {
        animation: scaleIn 0.5s ease-out forwards;
    }
    
    .delay-100 { animation-delay: 0.1s; opacity: 0; }
    .delay-200 { animation-delay: 0.2s; opacity: 0; }
    .delay-300 { animation-delay: 0.3s; opacity: 0; }
    .delay-400 { animation-delay: 0.4s; opacity: 0; }
    
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
    }
    
    .profile-header-bg {
        background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5)), 
                    url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&h=300&fit=crop') center/cover;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(147, 197, 253, 0.05));
        pointer-events: none;
    }
    
    .avatar-large {
        width: 120px;
        height: 120px;
        font-size: 48px;
        background: rgba(59, 130, 246, 0.1);
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        color: #3b82f6;
    }
    
    .stat-card {
        border-left: 3px solid;
        transition: all 0.3s ease;
        background: white;
    }
    
    .stat-card:hover {
        transform: translateX(5px);
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.08);
    }
    
    .action-card {
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        background: white;
    }
    
    .action-card:hover {
        border-color: rgba(59, 130, 246, 0.3);
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.08);
    }
    
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-modern tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.02);
        transform: scale(1.005);
    }

    .btn-primary-subtle {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
        transition: all 0.3s ease;
    }

    .btn-primary-subtle:hover {
        background: rgba(59, 130, 246, 0.15);
        border-color: rgba(59, 130, 246, 0.3);
        color: #2563eb;
        transform: translateY(-2px);
    }

    .section-header {
        background: rgba(59, 130, 246, 0.03);
        border-bottom: 1px solid rgba(59, 130, 246, 0.1);
    }
</style>

<div class="container mx-auto px-4 py-8">
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-white border-l-4 border-blue-500 text-gray-700 p-4 mb-6 rounded-lg shadow-lg animate-fadeInUp" role="alert">
            <div class="flex items-center">
                <i class="bi bi-check-circle-fill text-2xl mr-3 text-blue-500"></i>
                <div>
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Profile Header --}}
    <div class="bg-white rounded-3xl shadow-xl mb-8 overflow-hidden animate-fadeInUp">
        <div class="profile-header-bg h-32"></div>
        <div class="px-8 pb-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between -mt-16">
                <div class="flex flex-col md:flex-row items-center md:items-end space-y-4 md:space-y-0 md:space-x-6">
                    {{-- Profile Avatar --}}
                    <div class="avatar-large rounded-full flex items-center justify-center font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    
                    <div class="text-center md:text-left mb-4">
                        <h2 class="text-4xl font-bold text-gray-800 mb-2">{{ $user->name }}</h2>
                        <p class="text-gray-600 flex items-center justify-center md:justify-start mb-3">
                            <i class="bi bi-envelope mr-2"></i> {{ $user->email }}
                        </p>
                        
                        {{-- Role Badges --}}
                        <div class="flex flex-wrap gap-2 justify-center md:justify-start">
                            @if($user->role === 'admin')
                                <span class="px-4 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold border border-gray-200">
                                    <i class="bi bi-shield-check"></i> Admin
                                </span>
                            @endif
                            
                            @if($user->role === 'owner')
                                <span class="px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold border border-blue-200">
                                    <i class="bi bi-house-check"></i> Property Owner
                                </span>
                            @endif
                            
                            @if($user->role === 'agent')
                                <span class="px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold border border-blue-200">
                                    <i class="bi bi-briefcase"></i> Agent
                                </span>
                            @endif
                            
                            @if(!in_array($user->role, ['admin', 'owner', 'agent']))
                                <span class="px-4 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold border border-gray-200">
                                    <i class="bi bi-person"></i> User
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('profile.edit') }}" 
                       class="inline-flex items-center px-6 py-3 btn-primary-subtle font-semibold rounded-xl">
                        <i class="bi bi-pencil mr-2"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats (For Owners) --}}
    @if($user->role === 'owner' && $properties->count() > 0)
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-md stat-card border-blue-400 card-hover animate-scaleIn delay-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Total Properties</p>
                    <h3 class="text-4xl font-bold text-gray-800">{{ $stats['total_properties'] }}</h3>
                </div>
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-buildings text-3xl text-blue-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-md stat-card border-blue-400 card-hover animate-scaleIn delay-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Approved</p>
                    <h3 class="text-4xl font-bold text-gray-800">{{ $stats['approved_properties'] }}</h3>
                </div>
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-check-circle text-3xl text-blue-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-md stat-card border-blue-400 card-hover animate-scaleIn delay-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Pending Review</p>
                    <h3 class="text-4xl font-bold text-gray-800">{{ $stats['pending_properties'] }}</h3>
                </div>
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-clock-history text-3xl text-blue-500"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="bg-white rounded-3xl shadow-lg mb-8 overflow-hidden animate-fadeInUp delay-100">
        <div class="section-header px-8 py-6">
            <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="bi bi-lightning-charge-fill text-blue-500 mr-3"></i>
                Quick Actions
            </h5>
        </div>
        <div class="p-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Register as Owner --}}
                @if($user->role !== 'owner' && $user->role !== 'admin')
                <div class="action-card rounded-2xl p-6 text-center card-hover">
                    <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-house-heart text-4xl text-blue-500"></i>
                    </div>
                    <h6 class="text-xl font-bold text-gray-800 mb-2">Property Owner</h6>
                    <p class="text-gray-600 text-sm mb-4">List your properties for rent or sale</p>
                    <a href="{{ route('owner.register') }}" 
                       class="inline-block px-6 py-2 btn-primary-subtle font-semibold rounded-lg">
                        Register Now
                    </a>
                </div>
                @endif

                {{-- Register as Agent --}}
                @if($user->role !== 'agent' && $user->role !== 'admin')
                <div class="action-card rounded-2xl p-6 text-center card-hover">
                    <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-person-badge text-4xl text-blue-500"></i>
                    </div>
                    <h6 class="text-xl font-bold text-gray-800 mb-2">Become Agent</h6>
                    <p class="text-gray-600 text-sm mb-4">Help clients find dream properties</p>
                    <a href="{{ route('agent.register') }}" 
                       class="inline-block px-6 py-2 btn-primary-subtle font-semibold rounded-lg">
                        Register Now
                    </a>
                </div>
                @endif

                {{-- List Property (For Owners) --}}
                @if($user->role === 'owner')
                <div class="action-card rounded-2xl p-6 text-center card-hover">
                    <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-plus-circle text-4xl text-blue-500"></i>
                    </div>
                    <h6 class="text-xl font-bold text-gray-800 mb-2">Add Property</h6>
                    <p class="text-gray-600 text-sm mb-4">List a new property to portfolio</p>
                    <a href="{{ route('properties.create') }}" 
                       class="inline-block px-6 py-2 btn-primary-subtle font-semibold rounded-lg">
                        Add Now
                    </a>
                </div>
                @endif

                {{-- Browse Properties --}}
                <div class="action-card rounded-2xl p-6 text-center card-hover">
                    <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-search text-4xl text-blue-500"></i>
                    </div>
                    <h6 class="text-xl font-bold text-gray-800 mb-2">Browse</h6>
                    <p class="text-gray-600 text-sm mb-4">Explore available properties</p>
                    <a href="{{ route('properties.index') }}" 
                       class="inline-block px-6 py-2 btn-primary-subtle font-semibold rounded-lg">
                        Explore Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Agent Information --}}
    @if($agent)
    <div class="bg-white rounded-3xl shadow-lg mb-8 overflow-hidden animate-fadeInUp delay-200">
        <div class="section-header px-8 py-6">
            <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="bi bi-briefcase-fill mr-3 text-blue-500"></i>
                Agent Information
            </h5>
        </div>
        <div class="p-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mr-4">
                            <i class="bi bi-building text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Business Name</p>
                            <p class="font-semibold text-gray-800">{{ $agent->business_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mr-4">
                            <i class="bi bi-geo-alt text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Operating Area</p>
                            <p class="font-semibold text-gray-800">{{ $agent->operating_area }}</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mr-4">
                            <i class="bi bi-shield-check text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            @if($agent->approved)
                                <span class="inline-block px-4 py-1 bg-blue-50 text-blue-700 rounded-full font-semibold text-sm border border-blue-200">
                                    <i class="bi bi-check-circle-fill"></i> Approved
                                </span>
                            @else
                                <span class="inline-block px-4 py-1 bg-gray-100 text-gray-700 rounded-full font-semibold text-sm border border-gray-200">
                                    <i class="bi bi-clock"></i> Pending Approval
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mr-4">
                            <i class="bi bi-calendar-check text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Registered</p>
                            <p class="font-semibold text-gray-800">{{ $agent->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- My Properties (For Owners) --}}
    @if($user->role === 'owner')
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden animate-fadeInUp delay-300">
        <div class="section-header px-8 py-6 flex justify-between items-center">
            <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="bi bi-building mr-3 text-blue-500"></i>
                My Properties
            </h5>
            <a href="{{ route('properties.create') }}" 
               class="px-6 py-2 btn-primary-subtle font-semibold rounded-lg">
                <i class="bi bi-plus-lg mr-2"></i> Add New
            </a>
        </div>
        <div class="p-8">
            @if($properties->isEmpty())
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-house-slash text-5xl text-blue-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Properties Yet</h3>
                    <p class="text-gray-600 mb-6">Start building your portfolio by listing your first property</p>
                    <a href="{{ route('properties.create') }}" 
                       class="inline-block px-8 py-3 btn-primary-subtle font-semibold rounded-xl">
                        <i class="bi bi-plus-circle mr-2"></i> List First Property
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full table-modern">
                        <thead>
                            <tr class="border-b-2 border-gray-100">
                                <th class="text-left py-4 px-4 font-semibold text-gray-700">Property</th>
                                <th class="text-left py-4 px-4 font-semibold text-gray-700">Type</th>
                                <th class="text-left py-4 px-4 font-semibold text-gray-700">Purpose</th>
                                <th class="text-left py-4 px-4 font-semibold text-gray-700">Price</th>
                                <th class="text-left py-4 px-4 font-semibold text-gray-700">Status</th>
                                <th class="text-center py-4 px-4 font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($properties as $property)
                            <tr>
                                <td class="py-4 px-4">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $property->title }}</p>
                                        <p class="text-sm text-gray-500 flex items-center mt-1">
                                            <i class="bi bi-geo-alt mr-1"></i> {{ $property->location }}
                                        </p>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-3 py-1 bg-gray-50 text-gray-700 rounded-lg text-sm font-medium border border-gray-200">
                                        {{ ucfirst($property->property_type) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm font-medium border border-blue-200">
                                        {{ ucfirst($property->purpose) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <p class="font-bold text-gray-800">TZS {{ number_format($property->price) }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    @if($property->status === 'approved')
                                        <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold border border-blue-200">
                                            <i class="bi bi-check-circle-fill"></i> Approved
                                        </span>
                                    @elseif($property->status === 'pending')
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold border border-gray-200">
                                            <i class="bi bi-clock"></i> Pending
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold border border-gray-200">
                                            <i class="bi bi-x-circle-fill"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <a href="{{ route('properties.show', $property) }}" 
                                       class="inline-block px-4 py-2 btn-primary-subtle font-semibold rounded-lg">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection