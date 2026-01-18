@extends('layouts.app')

@section('content')

 {{-- ERROR MESSAGES --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
                <ul class="list-none">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

<form method="POST" action="{{ route('agent.store') }}" class="text-center">
    @csrf

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Business Name</label>
        <input type="text" name="business_name" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Phone Number</label>
        <input type="text" name="phone" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">License Number </label>
        <input type="text" name="license_number">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Nida Number </label>
        <input type="text" name="nida_number">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Address / Makazi</label>
        <input type="text" name="address">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Vodacom Lipa Number</label>
        <input type="text" name="lipa_number">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Operating Area</label>
        <input type="text" name="operating_area" required>
    </div>

    <div class="mt-6">
        <button 
            type="submit" 
            class="w-full bg-sky-600 text-white p-3 rounded hover:bg-blue-700 transition">
            Jisajili
        </button>
    </div>


   
</form>
@endsection   