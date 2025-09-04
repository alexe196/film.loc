<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieStoreRequest;
use App\Http\Requests\MovieUpdateRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Services\MovieService;

class MovieApiController extends Controller
{
    // GET /api/movies
    public function index()
    {
        $movies = Movie::with('genres')->paginate(15);
        return MovieResource::collection($movies);
    }

    // GET /api/movies/{id}
    public function show(Movie $movie)
    {
        $movie->load('genres');
        return new MovieResource($movie);
    }

    // POST /api/movies
    public function store(MovieStoreRequest $request, MovieService $service)
    {
        $movie = $service->store($request->validated());
        return (new MovieResource($movie))->response()->setStatusCode(201);
    }

    // PUT/PATCH /api/movies/{id}
    public function update(MovieUpdateRequest $request, Movie $movie, MovieService $service)
    {
        $movie = $service->update($movie, $request->validated());
        return new MovieResource($movie);
    }

    // DELETE /api/movies/{id}
    public function destroy(Movie $movie)
    {
        $movie->delete();
        return response()->json(['message' => 'deleted']);
    }

    // POST /api/movies/{id}/publish
    public function publish(Movie $movie, MovieService $service)
    {
        $movie = $service->publish($movie);
        return new MovieResource($movie);
    }
}
