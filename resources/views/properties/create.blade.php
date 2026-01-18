@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Property</h2>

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
<form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
    </div>

    <div class="mb-3">
        <label for="images" class="form-label">Property Images</label>
        <input type="file" name="images[]" multiple class="form-control">
        <small class="text-muted">You can upload multiple images (jpg, png, max 2MB each).</small>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Property Type</label>
        <select name="property_type" class="form-control">
            <option value="house">House</option>
            <option value="apartment">Apartment</option>
            <option value="land">Land</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Purpose</label>
        <select name="purpose" class="form-control">
            <option value="rent">Rent</option>
            <option value="sale">Sale</option>
            <option value="lease">Lease</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="{{ old('price') }}">
    </div>

    <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location') }}">
    </div>

    <div class="mb-3">
        <label>Area (sqm)</label>
        <input type="number" name="area_sq_m" class="form-control" value="{{ old('area_sq_m') }}">
    </div>

    <button class="btn btn-primary">Create Property</button>
</form>

       

</div>
@endsection
