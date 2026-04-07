@extends('layouts.app')

@section('title', 'Dashboard - Alumni Management')

@section('content')
<div class="hero">
    <h1>Welcome, {{ auth()->user()->name }}!</h1>
    <p>You are logged in as <strong>{{ ucfirst(auth()->user()->role) }}</strong>.</p>
    <div>
        @if(auth()->user()->isAdmin())
            <a class="btn" href="{{ route('alumni.create') }}">Add New Alumni</a>
        @endif
        <a class="btn btn-secondary" href="{{ route('alumni.index') }}">View All Records</a>
    </div>
</div>

<div class="card">
    <h1>Quick Actions</h1>
    <p class="subtext">Get started with managing the alumni records.</p>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">
        @if(auth()->user()->isAdmin())
            <a class="btn" href="{{ route('alumni.create') }}">Add Record</a>
        @endif
        <a class="btn btn-secondary" href="{{ route('alumni.index') }}">View Records</a>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="card">
    <h1 style="font-size: 1.5rem;">Admin Panel</h1>
    <p class="subtext">As an admin, you have full access to Create, Read, Update, and Delete alumni records.</p>
</div>
@else
<div class="card">
    <h1 style="font-size: 1.5rem;">User Access</h1>
    <p class="subtext">As a user, you can view alumni records. Contact an admin for record modifications.</p>
</div>
@endif
@endsection
