@extends('layouts.app')

@section('content')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .animate-slideIn {
        animation: slideIn 0.6s ease-out forwards;
    }
    
    .delay-100 { animation-delay: 0.1s; opacity: 0; }
    .delay-200 { animation-delay: 0.2s; opacity: 0; }
    
    .input-modern {
        transition: all 0.3s ease;
        border: 2px solid #e5e7eb;
    }
    
    .input-modern:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }
    
    .btn-modern {
        transition: all 0.3s ease;
        font-weight: 600;
    }
    
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .card-modern {
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .card-modern:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        
        {{-- Page Header --}}
        <div class="mb-8 animate-fadeInUp">
            <a href="{{ route('profile.show') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Back to Profile
            </a>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Account Settings</h1>
            <p class="text-gray-600">Manage your profile information and security settings</p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-white border-l-4 border-green-500 rounded-xl p-4 mb-6 shadow-lg animate-fadeInUp" role="alert">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle-fill text-green-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-gray-800 font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Edit Profile Information --}}
        <div class="bg-white rounded-2xl shadow-lg mb-6 overflow-hidden card-modern animate-fadeInUp">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="bi bi-person-circle mr-3 text-gray-700"></i>
                    Profile Information
                </h5>
            </div>
            <div class="p-8">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="input-modern w-full px-4 py-3 rounded-xl @error('name') border-red-500 @enderror" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', $user->name) }}"
                            placeholder="Enter your full name"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            class="input-modern w-full px-4 py-3 rounded-xl @error('email') border-red-500 @enderror" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}"
                            placeholder="your.email@example.com"
                            required
                        >
                        @error('email')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Role Display (Read-only) --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Account Type</label>
                        <div class="mb-2">
                            @if($user->role === 'admin')
                                <span class="inline-flex items-center px-4 py-2 bg-red-100 text-red-800 rounded-full font-semibold text-sm">
                                    <i class="bi bi-shield-check mr-2"></i> Admin
                                </span>
                            @endif
                            
                            @if($user->role === 'owner')
                                <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-full font-semibold text-sm">
                                    <i class="bi bi-house-check mr-2"></i> Property Owner
                                </span>
                            @endif
                            
                            @if($user->role === 'agent')
                                <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-full font-semibold text-sm">
                                    <i class="bi bi-briefcase mr-2"></i> Agent
                                </span>
                            @endif
                            
                            @if(!in_array($user->role, ['admin', 'owner', 'agent']))
                                <span class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-full font-semibold text-sm">
                                    <i class="bi bi-person mr-2"></i> User
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-500 text-sm">
                            Want to change your account type? Register as an 
                            <a href="{{ route('agent.register') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Agent</a> or 
                            <a href="{{ route('owner.register') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Owner</a>.
                        </p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4 justify-between pt-4">
                        <a href="{{ route('profile.show') }}" class="btn-modern px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 text-center">
                            <i class="bi bi-x-lg mr-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn-modern px-8 py-3 bg-gray-900 text-white rounded-xl hover:bg-gray-800">
                            <i class="bi bi-check-lg mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-2xl shadow-lg mb-6 overflow-hidden card-modern animate-fadeInUp delay-100">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="bi bi-shield-lock mr-3 text-gray-700"></i>
                    Change Password
                </h5>
            </div>
            <div class="p-8">
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Current Password --}}
                    <div class="mb-6">
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Current Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            class="input-modern w-full px-4 py-3 rounded-xl @error('current_password') border-red-500 @enderror" 
                            id="current_password" 
                            name="current_password"
                            placeholder="Enter your current password"
                            required
                        >
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="mb-6">
                        <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            New Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            class="input-modern w-full px-4 py-3 rounded-xl @error('new_password') border-red-500 @enderror" 
                            id="new_password" 
                            name="new_password"
                            placeholder="Enter new password"
                            minlength="8"
                            required
                        >
                        <p class="text-gray-500 text-sm mt-2">Must be at least 8 characters long</p>
                        @error('new_password')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Confirm New Password --}}
                    <div class="mb-6">
                        <label for="new_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm New Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            class="input-modern w-full px-4 py-3 rounded-xl" 
                            id="new_password_confirmation" 
                            name="new_password_confirmation"
                            placeholder="Confirm your new password"
                            minlength="8"
                            required
                        >
                    </div>

                    {{-- Action Button --}}
                    <div class="pt-4">
                        <button type="submit" class="btn-modern w-full px-8 py-3 bg-gray-900 text-white rounded-xl hover:bg-gray-800">
                            <i class="bi bi-shield-check mr-2"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Account Information --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-modern animate-fadeInUp delay-200">
            <div class="p-8">
                <h6 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <i class="bi bi-info-circle mr-2"></i>
                    Account Information
                </h6>
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">Member Since</span>
                        <span class="text-gray-900 font-semibold">{{ $user->created_at->format('F d, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <span class="text-gray-600 font-medium">Last Updated</span>
                        <span class="text-gray-900 font-semibold">{{ $user->updated_at->format('F d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection