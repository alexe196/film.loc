<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'status'     => $this->status,
            'poster_url' => $this->poster_url,
            'genres'     => GenreResource::collection($this->whenLoaded('genres')),
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
