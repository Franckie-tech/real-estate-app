{{-- resources/views/admin/users.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-modern tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.01);
    }
</style>

<div class="container mx-auto px-4 py-8">
    {{-- Page Header --}}
    <div class="mb-8 animate-fadeInUp">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">User Management</h1>
        <p class="text-gray-600">View and manage all registered users</p>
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

    {{-- Stats Cards --}}
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover animate-fadeInUp">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Total Users</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $users->count() }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-people text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover animate-fadeInUp" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Admins</p>
                    <h3 class="text-3xl font-bold text-red-600">{{ $users->where('role', 'admin')->count() }}</h3>
                </div>
                <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-shield-check text-2xl text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover animate-fadeInUp" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Owners</p>
                    <h3 class="text-3xl font-bold text-green-600">{{ $users->where('role', 'owner')->count() }}</h3>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-house-check text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover animate-fadeInUp" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">Agents</p>
                    <h3 class="text-3xl font-bold text-blue-600">{{ $users->where('role', 'agent')->count() }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-briefcase text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-fadeInUp" style="animation-delay: 0.4s">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
            <h5 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="bi bi-list-ul mr-3"></i>
                All Users
            </h5>
        </div>
        
        <div class="p-8">
            <div class="overflow-x-auto">
                <table class="w-full table-modern">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="text-left py-4 px-4 font-semibold text-gray-700">ID</th>
                            <th class="text-left py-4 px-4 font-semibold text-gray-700">Name</th>
                            <th class="text-left py-4 px-4 font-semibold text-gray-700">Email</th>
                            <th class="text-left py-4 px-4 font-semibold text-gray-700">Role</th>
                            <th class="text-left py-4 px-4 font-semibold text-gray-700">Joined</th>
                            <th class="text-center py-4 px-4 font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                        <tr>
                            <td class="py-4 px-4">
                                <span class="font-mono text-sm text-gray-600">#{{ $user->id }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <p class="text-gray-600">{{ $user->email }}</p>
                            </td>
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
                                <p class="text-gray-600 text-sm">{{ $user->created_at->format('M d, Y') }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- View Details --}}
                                    <button onclick="showUserDetails({{ $user->id }})" 
                                            class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-semibold">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                    
                                    {{-- Reset Password --}}
                                    <button onclick="resetPassword({{ $user->id }})" 
                                            class="px-3 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors text-sm font-semibold">
                                        <i class="bi bi-key"></i> Reset
                                    </button>
                                    
                                    {{-- Delete User (if not current user) --}}
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to delete this user?')"
                                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-semibold">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-people text-6xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg">No users found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- User Details Modal (Simple) --}}
<script>
function showUserDetails(userId) {
    alert('User ID: ' + userId + '\nFull details feature coming soon!');
}

function resetPassword(userId) {
    if(confirm('Reset password for this user? They will need to use password recovery.')) {
        // You'll need to create this route
        window.location.href = '/admin/users/' + userId + '/reset-password';
    }
}
</script>
@endsection