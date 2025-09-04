<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GenreResource;
use App\Http\Resources\MovieResource;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreApiController extends Controller
{
    // GET /api/genres
    public function index()
    {
        return GenreResource::collection(Genre::orderBy('name')->get());
    }

    // GET /api/genres/{id}
    public function show(Genre $genre)
    {
        $movies = $genre->movies()->with('genres')->paginate(15);
        return MovieResource::collection($movies);
    }
}
