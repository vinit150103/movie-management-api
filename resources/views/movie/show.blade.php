
@extends('layouts/app')

@section('title', 'Movies')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">🎥 Movies</h4>
    </div>
    <div class="card-body">
        <p>Welcome to the movie list page.</p>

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
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No movies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>


    </div>
</div>

@endsection('content')