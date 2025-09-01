@extends('layouts/app')
@section('content')
 <div class="text-center mb-5">
            <h1 class="fw-bold text-warning">🎬 Movie Management System</h1>
            <p class="lead">Manage your movies easily – Add, View, Update, and Delete movies.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Insert Movie -->
            <div class="col-md-3">
                <div class="card bg-secondary text-light shadow-lg h-100">
                    <div class="card-body text-center">
                        <h4 class="card-title">➕ Insert Movie</h4>
                        <p class="card-text">Add a new movie to the database.</p>
                        <a href="{{ url('/vinsert') }}" class="btn btn-warning">Insert</a>
                    </div>
                </div>
            </div>

            <!-- List Movies -->
            <div class="col-md-3">
                <div class="card bg-secondary text-light shadow-lg h-100">
                    <div class="card-body text-center">
                        <h4 class="card-title">📋 List Movies</h4>
                        <p class="card-text">View all movies in the collection.</p>
                        <a href="{{ route('list') }}" class="btn btn-warning">View List</a>
                    </div>
                </div>
            </div>


@endsection
