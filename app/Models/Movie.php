<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{
    protected $fillable = ['title', 'status', 'poster_path'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    protected function posterUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->poster_path ?: 'posters/default.jpg';
            return Storage::disk('public')->url($path);
        });
    }
}
