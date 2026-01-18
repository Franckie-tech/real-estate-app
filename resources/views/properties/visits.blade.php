@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Scheduled Visits for {{ $property->title }}</h2>

    @if($visits->isEmpty())
        <p>No visits scheduled yet.</p>
    @else
        @foreach($visits as $visit)
            <div class="border p-2 mb-2">
                <p>Buyer: {{ $visit->buyer->name }}</p>
                <p>Date: {{ $visit->visit_date }} {{ $visit->visit_time ?? '' }}</p>
                <p>Status: {{ $visit->status }}</p>

                @if($visit->status === 'PENDING')
                    <form action="{{ route('visits.updateStatus', [$visit->id, 'CONFIRMED']) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Confirm</button>
                    </form>
                    <form action="{{ route('visits.updateStatus', [$visit->id, 'CANCELLED']) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                    </form>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection
