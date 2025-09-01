@extends('layouts/app')

@section('title', 'Movies List')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center text-primary">🎬 Movies List</h2>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Movies Table -->
    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Director</th>
                <th>Release Year</th>
                <th>Genre</th>
                <th>Rating</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movies as $movie)
                <tr>
            <td>{{ $movie->title }}</td>
            <td>{{ $movie->director }}</td>
            <td>{{ $movie->releaseYear }}</td>
            <td>{{ $movie->genre }}</td>
            <td>{{ $movie->rating }}</td>
                    <td> <a href="/csearch/{{$movie['mmid']}}" class="btn btn-success form-control me-1" style="text-decoration: none;">Update</a> </td>
                    <td><a class="btn btn-danger form-control  me-1" href="/cdelete/{{$movie['mmid']}}" style="text-decoration: none;">Delete</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No movies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Add Movie Button -->
    <div class="text-center mt-3">
        <a href="{{ route('insert') }}" class="btn btn-success">+ Add New Movie</a>
        <a href="{{ url('/') }}" class="btn btn-danger">Cancel</a>
    </div>
</div>
@endsection
