<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'collection_count' => $this->whenCounted('collection'),
            // Kata sandi dan remember_token tidak pernah dikirim melalui API Resource.
            'collection' => MediaResource::collection($this->whenLoaded('collection')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
