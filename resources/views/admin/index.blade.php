@extends('layouts.app')
@section('content')

<P>Welcome to the Admin Dashboard</P>
<p>These are the admin links</p>
<div>
    <li><a href="{{ route('admin.agents') }}">Properties</a></li>
</div>
@endsection