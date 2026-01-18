@extends('layouts.app')

@section('content')

<div class="container">
    {{-- Header with Back Button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Agent Approvals</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Flash Messages --}}
    
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Oops!</strong> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('success-alert')?.remove();
        }, 3000); // Disappears after 3 seconds
    </script>
    @endif

    {{-- Agents List --}}
    @if($agents->isEmpty())
        <div class="alert alert-info">
            <strong>No agents yet!</strong> There are no agents registered in the system.
        </div>
    @else
        {{-- Summary --}}
        <div class="mb-3">
            <p class="text-muted">
                Showing {{ $agents->count() }} agent(s) | 
                <strong>{{ $agents->where('approved', false)->count() }}</strong> pending approval
            </p>
        </div>

        {{-- Agent Cards --}}
        @foreach ($agents as $agent)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        {{-- Agent Info --}}
                        <div class="col-md-8">
                            <h5 class="card-title">
                                {{ $agent->user->name }}
                                @if($agent->approved)
                                    <span class="badge bg-success ms-2">✓ Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark ms-2">⏳ Pending</span>
                                @endif
                            </h5>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong>📧 Email:</strong><br>
                                        {{ $agent->user->email }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>🏢 Business Name:</strong><br>
                                        {{ $agent->business_name }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong>📍 Operating Area:</strong><br>
                                        {{ $agent->operating_area }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>📅 Registered:</strong><br>
                                        {{ $agent->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="col-md-4 d-flex align-items-center justify-content-end">
                            @if(!$agent->approved)
                                <div class="d-grid gap-2">
                                    <form method="POST" action="{{ route('admin.agents.approve', $agent) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100">
                                            ✓ Approve Agent
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.agents.reject', $agent) }}" 
                                          onsubmit="return confirm('Are you sure you want to reject this agent?')">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100">
                                            ✗ Reject Agent
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection