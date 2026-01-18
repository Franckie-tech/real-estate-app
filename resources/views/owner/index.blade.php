@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">🏠 Register as Property Owner</h4>
                </div>
                <div class="card-body">
                    {{-- Flash Messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Oops!</strong> Please fix the following:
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

                    {{-- Information Box --}}
                    <div class="alert alert-info mb-4">
                        <h5 class="alert-heading">📋 About Property Owner Registration</h5>
                        <p class="mb-2">By registering as a property owner, you'll be able to:</p>
                        <ul class="mb-0">
                            <li>List your properties for rent, sale, or lease</li>
                            <li>Manage your property listings</li>
                            <li>Receive inquiries from potential tenants/buyers</li>
                            <li>Update property information anytime</li>
                        </ul>
                    </div>

                    {{-- Registration Form --}}
                    <form method="POST" action="{{ route('owner.store') }}" id="ownerForm">
                        @csrf

                        {{-- Current User Info (Read-only) --}}
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Your Account Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Name:</strong> {{ auth()->user()->name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Terms and Conditions --}}
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Owner Responsibilities</h6>
                                <div class="form-text mb-3">
                                    As a property owner on this platform, you agree to:
                                    <ul class="mt-2">
                                        <li>Provide accurate and truthful information about your properties</li>
                                        <li>Own or have legal authority to list the properties</li>
                                        <li>Keep property information up-to-date</li>
                                        <li>Respond to legitimate inquiries in a timely manner</li>
                                        <li>Comply with all local real estate laws and regulations</li>
                                    </ul>
                                </div>

                                {{-- Confirmation Checkbox --}}
                                <div class="form-check">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        name="confirm_ownership" 
                                        id="confirm_ownership"
                                        value="1"
                                        required
                                    >
                                    <label class="form-check-label" for="confirm_ownership">
                                        <strong>I confirm that I own or have legal authority to list properties on this platform, and I agree to the terms above.</strong>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                ← Back to Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                                Register as Owner
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Additional Help --}}
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">❓ Need Help?</h6>
                    <p class="card-text mb-0">
                        If you have questions about the registration process or property listings, 
                        please contact our support team.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Optional: Add confirmation before submitting
    document.getElementById('ownerForm').addEventListener('submit', function(e) {
        const checkbox = document.getElementById('confirm_ownership');
        if (!checkbox.checked) {
            e.preventDefault();
            alert('Please confirm that you agree to the terms and conditions.');
        }
    });
</script>
@endsection