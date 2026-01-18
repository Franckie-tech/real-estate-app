@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <h1 class="text-2xl font-bold mb-4">Become an Agent</h1>
    <p>
        This page will collect agent credentials and business details.

    </p>
    <a href="{{ route('agent.register') }}">Jisajili</a>
</div>
@endsection
