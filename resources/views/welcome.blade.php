@extends('layouts.app')

@section('title', 'Alumni Management System')

@section('content')
<div class="hero">
    <h1>Welcome to Alumni Management System</h1>
    <p>Manage alumni records efficiently. Please login or register to get started.</p>
    <div>
        <a class="btn" href="{{ route('login') }}">Login</a>
        <a class="btn btn-secondary" href="{{ route('register') }}">Register</a>
    </div>
</div>
@endsection
