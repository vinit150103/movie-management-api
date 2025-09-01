@extends('layouts/app')

@section('title', 'Update Movie')

@section('content')

<form action="/cupdate" method="post" enctype="multipart/form-data" >
    @csrf

<div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6 mt-3 border shadow p-4">
        <h1 class="text-center text-primary">Update Movie</h1>

        <div class="mb-3">
            <!-- <label class="form-label">ID</label> -->
            <input type="hidden" name="mmid" value="{{ $movie->mmid }}">
        </div>
     
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" value="{{$movie['title']}}">
        </div>

        <div class="mb-3">
            <label class="form-label">Director</label>
            <input type="text" class="form-control" name="director" value="{{$movie['director']}}" >
        </div>

        <div class="mb-3">
            <label class="form-label">Release Year</label>
            <input type="number" class="form-control" name="releaseYear" value="{{$movie['releaseYear']}}" >
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" class="form-control" name="genre" value="{{$movie['genre']}}">
        </div>

        <div class="mb-3">
            <label class="form-label">Rating</label>
            <input type="number" class="form-control" name="rating" value="{{$movie['rating']}}" >
        </div>

        <div class="form-group d-flex gap-2 mt-3">
            <input type="submit" class="btn btn-success w-50" value="Update">
            <a href="{{ route('list') }}" class="btn btn-secondary w-50">Cancel</a>
        </div>
    </div>
</div>
</form>

@endsection
