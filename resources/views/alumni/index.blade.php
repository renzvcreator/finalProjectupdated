@extends('layouts.app')

@section('title', 'View Alumni Records')

@section('content')
<div class="card">
    <h1>Alumni Records</h1>
    <p class="subtext">
        @if(auth()->user()->isAdmin())
            Manage all alumni records. Click on actions to edit details, or delete records.
        @else
            View all alumni records below.
        @endif
    </p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <span><strong>Total Alumni:</strong> {{ $alumni->count() }}</span>
        @if(auth()->user()->isAdmin())
            <a class="btn" href="{{ route('alumni.create') }}">Add New Alumni</a>
        @endif
    </div>

    @if($alumni->isEmpty())
        <div class="alert" style="background:#fff5f5;color:#7f1d1d;border-left-color:#dc2626;">
            No records found.
            @if(auth()->user()->isAdmin())
                <a href="{{ route('alumni.create') }}">Add one now</a>.
            @endif
        </div>
    @else
    <div class="alumni-grid">
        @foreach($alumni as $item)
        <div class="alumni-card">
            <h3>{{ $item->full_name }}</h3>
            <p><strong>Course:</strong> {{ $item->course }}</p>
            <p><strong>Year Graduated:</strong> {{ $item->year_graduated }}</p>
            <p><strong>Email:</strong> {{ $item->email }}</p>
            <p><strong>Phone:</strong> {{ $item->phone ?? 'Not provided' }}</p>
            @if(auth()->user()->isAdmin())
            <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                <a class="btn btn-secondary" href="{{ route('alumni.edit', $item) }}">Edit</a>
                <form action="{{ route('alumni.destroy', $item) }}" method="POST" style="display:inline-block; margin:0;">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this record?');">Delete</button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
