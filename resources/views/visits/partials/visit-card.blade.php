{{-- Visit Card Component --}}
<div class="col-md-6 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-header {{ 
            $visit->status === 'PENDING' ? 'bg-warning' : 
            ($visit->status === 'CONFIRMED' ? 'bg-success text-white' : 'bg-danger text-white') 
        }}">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    {{ $visit->property->title }}
                </h5>
                <span class="badge {{ 
                    $visit->status === 'PENDING' ? 'bg-dark' : 
                    ($visit->status === 'CONFIRMED' ? 'bg-light text-dark' : 'bg-light text-dark') 
                }}">
                    {{ $visit->status }}
                </span>
            </div>
        </div>

        <div class="card-body">
            {{-- Property Details --}}
            <div class="mb-3">
                <h6 class="text-muted">Property Details</h6>
                <p class="mb-1">
                    <strong>📍 Location:</strong> {{ $visit->property->location }}
                </p>
                <p class="mb-1">
                    <strong>💰 Price:</strong> {{ number_format($visit->property->price) }} TZS
                </p>
                <p class="mb-0">
                    <strong>🏠 Type:</strong> {{ ucfirst($visit->property->property_type ?? 'N/A') }}
                </p>
            </div>

            <hr>

            {{-- Visitor Information --}}
            <div class="mb-3">
                <h6 class="text-muted">Visitor Information</h6>
                <p class="mb-1">
                    <strong>👤 Name:</strong> {{ $visit->buyer->name }}
                </p>
                <p class="mb-1">
                    <strong>📧 Email:</strong> 
                    <a href="mailto:{{ $visit->buyer->email }}">{{ $visit->buyer->email }}</a>
                </p>
                @if($visit->buyer->phone_number)
                    <p class="mb-0">
                        <strong>📞 Phone:</strong> {{ $visit->buyer->phone_number }}
                    </p>
                @endif
            </div>

            <hr>

            {{-- Visit Schedule --}}
            <div class="mb-3">
                <h6 class="text-muted">Visit Schedule</h6>
                <p class="mb-1">
                    <strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($visit->visit_date)->format('l, F j, Y') }}
                </p>
                <p class="mb-0">
                    <strong>⏰ Time:</strong> {{ $visit->visit_time ? \Carbon\Carbon::parse($visit->visit_time)->format('g:i A') : 'Flexible' }}
                </p>
            </div>

            {{-- Message from Visitor --}}
            @if($visit->message)
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted">Message</h6>
                    <div class="alert alert-light mb-0">
                        <small>{{ $visit->message }}</small>
                    </div>
                </div>
            @endif

            {{-- Timestamps --}}
            <hr>
            <div class="small text-muted">
                <p class="mb-1">
                    <strong>Requested:</strong> {{ $visit->created_at->diffForHumans() }}
                </p>
                @if($visit->updated_at != $visit->created_at)
                    <p class="mb-0">
                        <strong>Last Updated:</strong> {{ $visit->updated_at->diffForHumans() }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Action Buttons (Only for Pending) --}}
        @if($showActions && $visit->status === 'PENDING')
            <div class="card-footer bg-light">
                <div class="d-flex gap-2">
                    <form action="{{ route('visits.updateStatus', [$visit->id, 'CONFIRMED']) }}" method="POST" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" onclick="return confirm('Confirm this visit request?')">
                            ✅ Confirm Visit
                        </button>
                    </form>
                    <form action="{{ route('visits.updateStatus', [$visit->id, 'CANCELLED']) }}" method="POST" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Cancel this visit request?')">
                            ❌ Decline Visit
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Contact Visitor Button (for confirmed visits) --}}
        @if($visit->status === 'CONFIRMED' && $visit->buyer->phone_number)
            <div class="card-footer bg-light">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $visit->buyer->phone_number) }}?text=Hi%20{{ urlencode($visit->buyer->name) }}!%0A%0AThis%20is%20regarding%20your%20scheduled%20visit%20for:%0A📍%20{{ urlencode($visit->property->title) }}%0A📅%20{{ urlencode(\Carbon\Carbon::parse($visit->visit_date)->format('F j, Y')) }}%0A%0ALooking%20forward%20to%20meeting%20you!" 
                   target="_blank" 
                   class="btn btn-info w-100 text-white">
                    💬 Contact via WhatsApp
                </a>
            </div>
        @endif
    </div>
</div>