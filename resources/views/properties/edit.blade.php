@extends('layouts.app')

@section('content')

  @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    
<div class="container">
    <h2>Edit Property</h2>

    <form method="POST" action="{{ route('properties.update', $property) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $property->title) }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">
                {{ old('description', $property->description) }}
            </textarea>
        </div>

        <div class="mb-3">
            <label>Property Type</label>
            <select name="property_type" class="form-control">
                <option value="house" @selected($property->property_type === 'house')>House</option>
                <option value="apartment" @selected($property->property_type === 'apartment')>Apartment</option>
                <option value="land" @selected($property->property_type === 'land')>Land</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Purpose</label>
            <select name="purpose" class="form-control">
                <option value="rent" @selected($property->purpose === 'rent')>Rent</option>
                <option value="sale" @selected($property->purpose === 'sale')>Sale</option>
                <option value="lease" @selected($property->purpose === 'lease')>Lease</option>
            </select>
        </div>

        <button class="btn btn-success">Update Property</button>
    </form>
</div>
@endsection
