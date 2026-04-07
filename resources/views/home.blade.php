@extends('layouts.app')

@section('title', 'Alumni Management Dashboard')

@section('content')
<div class="hero">
    <h1>Welcome to Alumni Management System</h1>
    <p>this system is partial and this is the view for the Admin for my final project.</p>
    <div>
        <a class="btn" href="{{ route('alumni.create') }}">Add New Alumni</a>
        <a class="btn btn-secondary" href="{{ route('alumni.index') }}">View All Records</a>
    </div>
</div>

<div class="card">
    <h1>Quick Actions</h1>
    <p class="subtext">Get started with managing the alumnis records.</p>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">
        <a class="btn" href="{{ route('alumni.create') }}"> Add Record</a>
        <a class="btn btn-secondary" href="{{ route('alumni.index') }}"> View Records</a>
    </div>
</div>
@endsection