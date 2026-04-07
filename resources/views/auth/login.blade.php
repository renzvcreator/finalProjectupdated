@extends('layouts.app')

@section('title', 'Login - Alumni Management')

@section('content')
<div class="card" style="max-width: 500px; margin: 60px auto;">
    <h1 style="font-size: 2rem;">Login</h1>
    <p class="subtext">Sign in to access the Alumni Management System.</p>

    @if(session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="remember" style="width:auto;">
                <span>Remember me</span>
            </label>
        </div>
        <button type="submit" class="btn">Log In</button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        Don't have an account? <a href="{{ route('register') }}" style="color:#ff0000; font-weight:600;">Register here</a>
    </p>
</div>
@endsection
