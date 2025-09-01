<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    // Insert new movie
    public function insert(Request $request)
    {
        if ($request->submit) {
            $movie = new Movie();
            $movie->title       = $request->title;
            $movie->director    = $request->director;
            $movie->releaseYear = $request->releaseYear;
            $movie->genre       = $request->genre;
            $movie->rating      = $request->rating;
            $movie->save();

            // Fetch all movies again for the list view
            $movies = Movie::all();
            return view("movie/listmovie", ["movies" => $movies]);
        }

        if ($request->cancel) {
            return view('movie/insert');
        }
    }

    // Show list of movies
    public function list()
    {
        $movies = Movie::all();
        return view("movie/listmovie", ["movies" => $movies]);
    }
   
    public function show()
    {
        $movies = Movie::all();
        return view("movie/show", ["movies" => $movies]);
    }

    // Update movie
    public function update(Request $request)
    {
        $movie = Movie::find($request->mmid);
        if ($movie) {
            $movie->title       = $request->title;
            $movie->director    = $request->director;
            $movie->releaseYear = $request->releaseYear;
            $movie->genre       = $request->genre;
            $movie->rating      = $request->rating;
            $movie->save();
        }

        return redirect()->route('list')->with('success', 'Movie updated successfully!');
    }

    // Delete movie
    public function delete($mmid)
    {
        $movie = Movie::find($mmid);
        if ($movie) {
            $movie->delete();
        }

        return redirect()->route('list')->with('success', 'Movie deleted successfully!');
    }

    // Search movie by ID and show update form
    public function search($mmid)
    {
        $movie = Movie::where('mmid', $mmid)->first();
        return view('movie/update', ['movie' => $movie]);
    }
}
