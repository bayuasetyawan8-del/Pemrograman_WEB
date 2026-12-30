<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'type',
        'genre',
        'category',
        'duration',
        'resolution',
        'reading_type',
        'total_pages',
        'volume',
        'description',
        'thumbnail_path',
    ];

    protected function casts(): array
    {
        return [
            'total_pages' => 'integer',
            'volume' => 'integer',
        ];
    }

    /** Pengguna yang menyimpan media ini di koleksi pribadinya. */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
