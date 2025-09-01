
@extends('layouts/app')

@section('title', 'Movies List')

@section('content')


<form action="cmovieinsert" method="post" enctype="multipart/form-data">
    @csrf
<div class="row">
 
    <div class="col-md-3"></div>
    <div class="col-md-6 mt-3 border shadow p-4">
          <h1 class="text-center text-success">Movie Insert</h1>
    <div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Title</label>
  <input type="text" class="form-control" name="title" value="" placeholder="Add Title">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Director</label>
  <input type="text" class="form-control" name="director" value="" placeholder="Add Director">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Release Year</label>
  <input type="number" class="form-control" name="releaseYear" value="" placeholder="Add Release Year">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Genre</label>
  <input type="text" class="form-control" name="genre" value="" placeholder="Add Genre">
</div>

<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Rating</label> 
  <input type="number" class="form-control" name="rating" value="" placeholder="Add Rating 1-5">
</div>
<div class="form-group d-flex gap-2 mt-3">
    <input type="submit" class="btn btn-primary w-50" name="submit" value="Submit">
    <a href="{{ url('/') }}" class="btn btn-danger w-50">Cancel</a>
</div>

    </div>
</div>
</form>


@endsection
