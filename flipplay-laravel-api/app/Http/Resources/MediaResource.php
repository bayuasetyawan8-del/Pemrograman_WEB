<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'category' => $this->category,
            'duration' => $this->duration,
            'resolution' => $this->resolution,
            'reading_type' => $this->reading_type,
            'total_pages' => $this->total_pages,
            'volume' => $this->volume,
            'description' => $this->description,
            'thumbnail_url' => $this->thumbnail_path ? Storage::disk('public')->url($this->thumbnail_path) : null,
            'users_count' => $this->whenCounted('users'),
            // Relasi hanya dikirim jika controller sudah melakukan eager loading.
            'users' => UserResource::collection($this->whenLoaded('users')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
