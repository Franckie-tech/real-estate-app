@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">🏘️ List Your Property</h4>
                </div>
                <div class="card-body">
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
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Info Alert --}}
                    <div class="alert alert-info mb-4">
                        <strong>📝 Note:</strong> Your property listing will be reviewed by our admin team before it goes live on the platform. This usually takes 24-48 hours.
                    </div>

                    {{-- Property Form --}}
                    <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Basic Information Section --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Title --}}
                                    <div class="col-md-12 mb-3">
                                        <label for="title" class="form-label">Property Title <span class="text-danger">*</span></label>
                                        <input 
                                            type="text" 
                                            class="form-control @error('title') is-invalid @enderror" 
                                            id="title" 
                                            name="title" 
                                            value="{{ old('title') }}"
                                            placeholder="e.g., Modern 3 Bedroom Apartment in Masaki"
                                            required
                                        >
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-3">
                                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                        <textarea 
                                            class="form-control @error('description') is-invalid @enderror" 
                                            id="description" 
                                            name="description" 
                                            rows="5"
                                            placeholder="Provide a detailed description of your property..."
                                            required
                                        >{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Property Details Section --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Property Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Property Type --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="property_type" class="form-label">Property Type <span class="text-danger">*</span></label>
                                        <select 
                                            class="form-select @error('property_type') is-invalid @enderror" 
                                            id="property_type" 
                                            name="property_type"
                                            required
                                        >
                                            <option value="">-- Select Type --</option>
                                            <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>House</option>
                                            <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                                            <option value="land" {{ old('property_type') == 'land' ? 'selected' : '' }}>Land</option>
                                            <option value="commercial" {{ old('property_type') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                                            <option value="office" {{ old('property_type') == 'office' ? 'selected' : '' }}>Office</option>
                                        </select>
                                        @error('property_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Purpose --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="purpose" class="form-label">Purpose <span class="text-danger">*</span></label>
                                        <select 
                                            class="form-select @error('purpose') is-invalid @enderror" 
                                            id="purpose" 
                                            name="purpose"
                                            required
                                        >
                                            <option value="">-- Select Purpose --</option>
                                            <option value="rent" {{ old('purpose') == 'rent' ? 'selected' : '' }}>For Rent</option>
                                            <option value="sale" {{ old('purpose') == 'sale' ? 'selected' : '' }}>For Sale</option>
                                            <option value="lease" {{ old('purpose') == 'lease' ? 'selected' : '' }}>For Lease</option>
                                        </select>
                                        @error('purpose')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Price --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label">Price (TZS) <span class="text-danger">*</span></label>
                                        <input 
                                            type="number" 
                                            class="form-control @error('price') is-invalid @enderror" 
                                            id="price" 
                                            name="price" 
                                            value="{{ old('price') }}"
                                            placeholder="e.g., 500000"
                                            step="0.01"
                                            required
                                        >
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Area --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="area_sq_m" class="form-label">Area (sq meters)</label>
                                        <input 
                                            type="number" 
                                            class="form-control @error('area_sq_m') is-invalid @enderror" 
                                            id="area_sq_m" 
                                            name="area_sq_m" 
                                            value="{{ old('area_sq_m') }}"
                                            placeholder="e.g., 150"
                                        >
                                        @error('area_sq_m')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Location --}}
                                    <div class="col-md-12 mb-3">
                                        <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                        <input 
                                            type="text" 
                                            class="form-control @error('location') is-invalid @enderror" 
                                            id="location" 
                                            name="location" 
                                            value="{{ old('location') }}"
                                            placeholder="e.g., Masaki, Dar es Salaam"
                                            required
                                        >
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Property Images Section --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Property Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="images" class="form-label">Upload Images</label>
                                    <input 
                                        type="file" 
                                        class="form-control @error('images') is-invalid @enderror" 
                                        id="images" 
                                        name="images[]" 
                                        multiple
                                        accept="image/*"
                                    >
                                    <small class="text-muted">You can upload multiple images (JPG, PNG, max 2MB each)</small>
                                    @error('images')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <a href="{{ route('owner.index') }}" class="btn btn-outline-secondary btn-lg">
                                ← Cancel
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                Submit Property for Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection