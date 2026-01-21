@extends('layouts.app')

@section('content')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .animate-fadeInUp { animation: fadeInUp 0.6s ease-out forwards; }
    .animate-slideIn { animation: slideIn 0.6s ease-out forwards; }
    .animate-pulse { animation: pulse 2s ease-in-out infinite; }
    
    .delay-100 { animation-delay: 0.1s; opacity: 0; }
    .delay-200 { animation-delay: 0.2s; opacity: 0; }
    .delay-300 { animation-delay: 0.3s; opacity: 0; }
    .delay-400 { animation-delay: 0.4s; opacity: 0; }
    
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); }
    
    .tab-button { transition: all 0.3s ease; }
    .tab-button.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .table-modern tbody tr { transition: all 0.2s ease; }
    .table-modern tbody tr:hover { background-color: #f8f9ff; transform: scale(1.01); }
    
    .stat-card { position: relative; overflow: hidden; }
    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
        transform: rotate(45deg);
        transition: all 0.5s ease;
    }
    .stat-card:hover::before { animation: shine 1.5s ease; }
    
    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
</style>

<div class="container mx-auto px-4 py-8">
    {{-- Page Header --}}
    <div class="mb-8 animate-fadeInUp">
        <h1 class="text-4xl font-bold text-gray-900 mb-2 flex items-center">
            <i class="bi bi-speedometer2 mr-3 text-purple-600"></i>
            Admin Dashboard
        </h1>
        <p class="text-gray-600">Manage agents, properties, and users from one central location</p>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-lg animate-fadeInUp">
            <div class="flex items-center">
                <i class="bi bi-check-circle-fill text-2xl mr-3"></i>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-lg animate-fadeInUp">
            <div class="flex items-center">
                <i class="bi bi-exclamation-circle-fill text-2xl mr-3"></i>
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Stats Overview --}}
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        {{-- Total Properties --}}
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-xl stat-card card-hover animate-fadeInUp">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-semibold mb-1">Total Properties</p>
                    <h3 class="text-4xl font-bold">{{ \App\Models\Property::count() }}</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="bi bi-building text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Pending Properties --}}
        <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-6 text-white shadow-xl stat-card card-hover animate-fadeInUp delay-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-semibold mb-1">Pending Properties</p>
                    <h3 class="text-4xl font-bold">{{ \App\Models\Property::where('status', 'pending')->count() }}</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm animate-pulse">
                    <i class="bi bi-clock-history text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Total Agents --}}
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl stat-card card-hover animate-fadeInUp delay-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-semibold mb-1">Total Agents</p>
                    <h3 class="text-4xl font-bold">{{ \App\Models\Agent::count() }}</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="bi bi-briefcase text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Total Users --}}
        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white shadow-xl stat-card card-hover animate-fadeInUp delay-300 cursor-pointer" onclick="window.location.href='{{ route('admin.users.index') }}'">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-semibold mb-1">Total Users</p>
                    <h3 class="text-4xl font-bold">{{ \App\Models\User::count() }}</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="bi bi-people text-3xl"></i>
                </div>
            </div>
            <p class="text-purple-100 text-xs mt-2">
                <i class="bi bi-arrow-right-circle"></i> Click to manage users
            </p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="bg-white rounded-2xl shadow-lg p-2 mb-6 animate-fadeInUp delay-400">
        <div class="flex flex-wrap gap-2">
            <button onclick="showTab('agents')" id="tab-agents" class="tab-button active flex-1 md:flex-none px-6 py-3 rounded-xl font-semibold">
                <i class="bi bi-briefcase mr-2"></i> Agent Approvals
            </button>
            <button onclick="showTab('properties')" id="tab-properties" class="tab-button flex-1 md:flex-none px-6 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-100">
                <i class="bi bi-building mr-2"></i> Property Approvals
            </button>
            <button onclick="showTab('users')" id="tab-users" class="tab-button flex-1 md:flex-none px-6 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-100">
                <i class="bi bi-people mr-2"></i> All Users
            </button>
        </div>
    </div>

    {{-- Tab Content --}}
    <div id="content-container">
        
        {{-- AGENTS TAB --}}
        <div id="content-agents" class="tab-content">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-8 py-6">
                    <h5 class="text-2xl font-bold text-white flex items-center">
                        <i class="bi bi-briefcase-fill mr-3"></i>
                        Agent Approval Requests
                    </h5>
                </div>
                
                <div class="p-8">
                    @if($agents->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="bi bi-briefcase text-5xl text-gray-400"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Agent Requests</h3>
                            <p class="text-gray-600">There are no agent approval requests at this time.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full table-modern">
                                <thead>
                                    <tr class="border-b-2 border-gray-200">
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Agent</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Business Name</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Operating Area</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Status</th>
                                        <th class="text-center py-4 px-4 font-semibold text-gray-700">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($agents as $agent)
                                    <tr>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                    {{ $agent->user ? strtoupper(substr($agent->user->name, 0, 1)) : '?' }}
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-800">{{ optional($agent->user)->name ?? 'No user' }}</p>
                                                    <p class="text-sm text-gray-500">{{ optional($agent->user)->email ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <p class="font-semibold text-gray-800">{{ $agent->business_name }}</p>
                                        </td>
                                        <td class="py-4 px-4">
                                            <p class="text-gray-600">{{ $agent->operating_area }}</p>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($agent->approved)
                                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-check-circle-fill"></i> Approved
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-clock"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center justify-center gap-2">
                                                @if(!$agent->approved)
                                                    <form action="{{ route('admin.agents.approve', $agent) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                                                            <i class="bi bi-check-lg"></i> Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.agents.reject', $agent) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-semibold">
                                                            <i class="bi bi-x-lg"></i> Reject
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-green-600 font-semibold">
                                                        <i class="bi bi-check-circle-fill"></i> Approved
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- PROPERTIES TAB --}}
        <div id="content-properties" class="tab-content hidden">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-8 py-6">
                    <h5 class="text-2xl font-bold text-white flex items-center">
                        <i class="bi bi-building mr-3"></i>
                        Pending Property Approvals
                    </h5>
                </div>
                
                <div class="p-8">
                    @php
                        $pendingProperties = \App\Models\Property::where('status', 'pending')->with('owner')->get();
                    @endphp
                    
                    @if($pendingProperties->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="bi bi-building text-5xl text-gray-400"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Pending Properties</h3>
                            <p class="text-gray-600">All properties have been reviewed.</p>
                        </div>
                    @else
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($pendingProperties as $property)
                            <div class="bg-white border-2 border-gray-200 rounded-2xl overflow-hidden card-hover">
                                {{-- Property Image --}}
                                <div class="h-48 bg-gradient-to-br from-gray-200 to-gray-300 relative">
                                    @if($property->images->first())
                                        <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" 
                                             alt="{{ $property->title }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="bi bi-image text-6xl text-gray-400"></i>
                                        </div>
                                    @endif
                                    <span class="absolute top-4 right-4 px-3 py-1 bg-yellow-500 text-white rounded-full text-xs font-bold">
                                        PENDING
                                    </span>
                                </div>
                                
                                {{-- Property Details --}}
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $property->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-3 flex items-center">
                                        <i class="bi bi-geo-alt text-red-500 mr-1"></i> {{ $property->location }}
                                    </p>
                                    <p class="text-2xl font-bold text-gray-900 mb-3">TZS {{ number_format($property->price) }}</p>
                                    
                                    <div class="flex items-center gap-3 mb-4 text-sm text-gray-600">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg">
                                            {{ ucfirst($property->property_type) }}
                                        </span>
                                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg">
                                            {{ ucfirst($property->purpose) }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-500 mb-4">
                                        <i class="bi bi-person"></i> Owner: <strong>{{ optional($property->owner)->name ?? 'N/A' }}</strong>
                                    </p>
                                    
                                    {{-- Actions --}}
                                    <div class="flex gap-2">
                                        <form action="{{ route('admin.property.approve', $property) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                                                <i class="bi bi-check-lg"></i> Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.property.reject', $property) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-semibold">
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- USERS TAB --}}
        <div id="content-users" class="tab-content hidden">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-8 py-6 flex justify-between items-center">
                    <h5 class="text-2xl font-bold text-white flex items-center">
                        <i class="bi bi-people-fill mr-3"></i>
                        All Users
                    </h5>
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-6 py-3 bg-white text-purple-600 rounded-xl hover:bg-purple-50 transition-colors font-semibold shadow-lg">
                        <i class="bi bi-gear-fill mr-2"></i> Manage All Users
                    </a>
                </div>
                
                <div class="p-8">
                    @php
                        $users = \App\Models\User::limit(10)->get();
                    @endphp
                    
                    @if($users->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="bi bi-people text-5xl text-gray-400"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Users Found</h3>
                            <p class="text-gray-600">No users are registered yet.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full table-modern">
                                <thead>
                                    <tr class="border-b-2 border-gray-200">
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Name</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Email</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Role</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Status</th>
                                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Joined</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($users as $user)
                                    <tr>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <span class="font-semibold text-gray-800">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 text-gray-600">{{ $user->email }}</td>
                                        <td class="py-4 px-4">
                                            @if($user->role === 'admin')
                                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-shield-check"></i> Admin
                                                </span>
                                            @elseif($user->role === 'owner')
                                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-house-check"></i> Owner
                                                </span>
                                            @elseif($user->role === 'agent')
                                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-briefcase"></i> Agent
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-person"></i> User
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            @if(isset($user->is_blocked) && $user->is_blocked)
                                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-x-circle"></i> Blocked
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                                    <i class="bi bi-check-circle"></i> Active
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-gray-600">{{ $user->created_at->format('d M, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-6 text-center">
                            <a href="{{ route('admin.users.index') }}" 
                               class="inline-block px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all font-semibold shadow-lg">
                                <i class="bi bi-arrow-right-circle mr-2"></i> View All Users & Manage
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function showTab(tab) {
    const tabs = ['agents', 'properties', 'users'];
    tabs.forEach(t => {
        document.getElementById('content-' + t).classList.add('hidden');
        document.getElementById('tab-' + t).classList.remove('active');
    });
    document.getElementById('content-' + tab).classList.remove('hidden');
    document.getElementById('tab-' + tab).classList.add('active');
}
</script>
@endsection