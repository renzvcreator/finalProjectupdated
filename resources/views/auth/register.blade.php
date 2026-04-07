@extends('layouts.app')

@section('title', 'Register - Alumni Management')

@section('content')
<div class="card" style="max-width: 500px; margin: 60px auto;">
    <h1 style="font-size: 2rem;">Register</h1>
    <p class="subtext">Create an account to access the Alumni Management System.</p>

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        Already have an account? <a href="{{ route('login') }}" style="color:#ff0000; font-weight:600;">Login here</a>
    </p>
</div>
@endsection
