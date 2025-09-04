<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieStoreRequest;
use App\Http\Requests\MovieUpdateRequest;
use App\Models\Genre;
use App\Models\Movie;
use App\Services\MovieService;

class MovieController extends Controller
{
    private MovieService $service;
    public function __construct( MovieService $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::with('genres')->latest()->paginate(20);
        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::orderBy('name')->get();
        return view('movies.create', compact('genres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovieStoreRequest $request)
    {
        $movie = $this->service->store($request->validated());
        return redirect()->route('movies.edit', $movie)->with('success', 'Фильм создан (черновик)');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        $movie->load('genres');
        $genres = Genre::orderBy('name')->get();
        return view('movies.edit', compact('movie','genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovieUpdateRequest $request, Movie $movie)
    {
        $this->service->update($movie, $request->validated());
        return back()->with('success', 'Фильм обновлён');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        $movie->delete();
        return back()->with('success', 'Фильм удалён');
    }

    public function publish(Movie $movie)
    {
        $this->service->publish($movie);
        return back()->with('success', 'Фильм опубликован');
    }

    public function onPublish(Movie $movie)
    {
        $this->service->onPublish($movie);
        return back()->with('success', 'Фильм добавлен в черновик');
    }
}
