@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>📅 My Visit Requests</h1>
                <a href="{{ route('properties.index') }}" class="btn btn-secondary">
                    ← Back to Properties
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($visits->isEmpty())
                <div class="alert alert-info text-center">
                    <h4>No visit requests yet</h4>
                    <p>Browse properties and schedule a visit to view them in person!</p>
                    <a href="{{ route('properties.index') }}" class="btn btn-primary mt-2">
                        Browse Properties
                    </a>
                </div>
            @else
                <div class="row">
                    @foreach($visits as $visit)
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-header {{ 
                                    $visit->status === 'PENDING' ? 'bg-warning' : 
                                    ($visit->status === 'CONFIRMED' ? 'bg-success text-white' : 'bg-danger text-white') 
                                }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">{{ $visit->property->title }}</h5>
                                        <span class="badge {{ 
                                            $visit->status === 'PENDING' ? 'bg-dark' : 
                                            ($visit->status === 'CONFIRMED' ? 'bg-light text-dark' : 'bg-light text-dark') 
                                        }}">
                                            {{ $visit->status }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Property Image --}}
                                @if($visit->property->images->first())
                                    <img src="{{ asset('storage/' . $visit->property->images->first()->image_path) }}" 
                                         class="card-img-top" 
                                         alt="{{ $visit->property->title }}"
                                         style="height: 200px; object-fit: cover;">
                                @endif

                                <div class="card-body">
                                    {{-- Property Details --}}
                                    <p class="mb-2">
                                        <strong>📍 Location:</strong> {{ $visit->property->location }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>💰 Price:</strong> {{ number_format($visit->property->price) }} TZS
                                    </p>
                                    <p class="mb-3">
                                        <strong>🏠 Type:</strong> {{ ucfirst($visit->property->property_type ?? 'N/A') }}
                                    </p>

                                    <hr>

                                    {{-- Visit Schedule --}}
                                    <h6 class="text-muted">Visit Schedule</h6>
                                    <p class="mb-1">
                                        <strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($visit->visit_date)->format('l, F j, Y') }}
                                    </p>
                                    <p class="mb-3">
                                        <strong>⏰ Time:</strong> {{ $visit->visit_time ? \Carbon\Carbon::parse($visit->visit_time)->format('g:i A') : 'Flexible' }}
                                    </p>

                                    {{-- Your Message --}}
                                    @if($visit->message)
                                        <hr>
                                        <h6 class="text-muted">Your Message</h6>
                                        <div class="alert alert-light">
                                            <small>{{ $visit->message }}</small>
                                        </div>
                                    @endif

                                    {{-- Owner Contact --}}
                                    <hr>
                                    <h6 class="text-muted">Property Owner</h6>
                                    <p class="mb-1">
                                        <strong>👤 Name:</strong> {{ $visit->property->owner->name }}
                                    </p>
                                    @if($visit->status === 'CONFIRMED' && $visit->property->owner->phone_number)
                                        <p class="mb-0">
                                            <strong>📞 Phone:</strong> {{ $visit->property->owner->phone_number }}
                                        </p>
                                    @endif

                                    {{-- Status Messages --}}
                                    <hr>
                                    @if($visit->status === 'PENDING')
                                        <div class="alert alert-warning small mb-0">
                                            ⏳ Waiting for owner's approval
                                        </div>
                                    @elseif($visit->status === 'CONFIRMED')
                                        <div class="alert alert-success small mb-0">
                                            ✅ Your visit has been confirmed! The owner is expecting you.
                                        </div>
                                    @else
                                        <div class="alert alert-danger small mb-0">
                                            ❌ This visit request was declined
                                        </div>
                                    @endif
                                </div>

                                {{-- Action Buttons --}}
                                <div class="card-footer bg-light">
                                    <div class="d-flex gap-2">
                                        {{-- View Property Button --}}
                                        <a href="{{ route('properties.show', $visit->property) }}" class="btn btn-primary flex-fill">
                                            👁️ View Property
                                        </a>

                                        {{-- WhatsApp Contact (if confirmed) --}}
                                        @if($visit->status === 'CONFIRMED' && $visit->property->owner->phone_number)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $visit->property->owner->phone_number) }}?text=Hi!%20This%20is%20regarding%20my%20scheduled%20visit%20for:%0A📍%20{{ urlencode($visit->property->title) }}%0A📅%20{{ urlencode(\Carbon\Carbon::parse($visit->visit_date)->format('F j, Y')) }}" 
                                               target="_blank" 
                                               class="btn btn-success flex-fill">
                                                💬 Contact Owner
                                            </a>
                                        @endif

                                        {{-- Cancel Button (if pending or confirmed) --}}
                                        @if(in_array($visit->status, ['PENDING', 'CONFIRMED']))
                                            <form action="{{ route('visits.cancel', $visit) }}" method="POST" class="flex-fill">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-danger w-100" 
                                                        onclick="return confirm('Are you sure you want to cancel this visit?')">
                                                    ❌ Cancel Visit
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection