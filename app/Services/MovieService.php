<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MovieService
{
    public function store(array $data): Movie
    {
        return DB::transaction(function () use ($data) {
            /** @var UploadedFile|null $poster */
            $poster = $data['poster'] ?? null;

            $movie = Movie::create([
                'title' => $data['title'],
                'status' => 'draft',
                'poster_path' => $poster ? $this->storePoster($poster) : null,
            ]);

            $movie->genres()->sync($data['genres']);

            return $movie->fresh(['genres']);
        });
    }

    public function update(Movie $movie, array $data): Movie
    {
        return DB::transaction(function () use ($movie, $data) {
            if (isset($data['title'])) {
                $movie->title = $data['title'];
            }

            if (isset($data['poster']) && $data['poster'] instanceof UploadedFile) {
                if ($movie->poster_path && Storage::disk('public')->exists($movie->poster_path)) {
                    Storage::disk('public')->delete($movie->poster_path);
                }
                $movie->poster_path = $this->storePoster($data['poster']);
            }

            $movie->save();

            if (isset($data['genres'])) {
                $movie->genres()->sync($data['genres']);
            }

            return $movie->fresh(['genres']);
        });
    }

    public function publish(Movie $movie): Movie
    {
        $movie->update(['status' => 'published']);
        return $movie->fresh(['genres']);
    }

    public function onPublish(Movie $movie): Movie
    {
        $movie->update(['status' => 'draft']);
        return $movie->fresh(['genres']);
    }

    protected function storePoster(UploadedFile $file): string
    {
        return $file->store('posters', 'public');
    }
}
