@extends('layouts.app')

@section('title', 'Add Alumni Record')

@section('content')
<div class="card">
    <h1>Add Alumni Record</h1>
    <p class="subtext">Fill out the form and click Save.</p>

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('alumni.store') }}">
        @csrf
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required>
        </div>
        <div class="form-group">
            <label for="course">Course</label>
            <input type="text" name="course" id="course" value="{{ old('course') }}" required>
        </div>
        <div class="form-group">
            <label for="year_graduated">Year Graduated</label>
            <input type="text" name="year_graduated" id="year_graduated" class="year-picker" value="{{ old('year_graduated') }}" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}">
        </div>
        <button type="submit" class="btn">Save Record</button>
    </form>
</div>
@endsection