@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Pending Properties Approval</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($properties->isEmpty())
        <p>No properties awaiting approval.</p>
    @else
        @foreach($properties as $property)
            <div class="card mb-2 p-2">
                <h4>{{ $property->title }}</h4>
                <p>{{ $property->description }}</p>
                <p><strong>Owner:</strong> {{ $property->user->name }}</p>
                <p><strong>Location:</strong> {{ $property->location }}</p>
                <p><strong>Price:</strong> {{ $property->price ?? 'N/A' }}</p>

                <form method="POST" action="{{ route('admin.property.approve', $property) }}" style="display:inline;">
                    @csrf
                    <button class="btn btn-success btn-sm">Approve</button>
                </form>

                <form method="POST" action="{{ route('admin.property.reject', $property) }}" style="display:inline;">
                    @csrf
                    <button class="btn btn-danger btn-sm">Reject</button>
                </form>
            </div>
        @endforeach
    @endif
</div>
@endsection
