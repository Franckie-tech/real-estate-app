@extends('layouts.app')
@section('content')
    <h1>Reset Password</h1>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="New Password" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">
            Reset Password
        </button>
    </form>
@endsection