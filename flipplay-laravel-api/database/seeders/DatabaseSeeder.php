<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'bayu@flipplay.test'],
            [
                'code' => 'USR001',
                'name' => 'Bayu',
                'password' => Hash::make('password123'),
            ]
        );

        $mediaItems = [
            [
                'code' => 'VID001',
                'title' => 'Frieren: Beyond Journey End',
                'type' => 'video',
                'genre' => 'Fantasy',
                'category' => 'anime',
                'duration' => '24 menit',
                'resolution' => '1080p',
                'description' => 'Anime fantasy tentang perjalanan setelah petualangan besar berakhir.',
            ],
            [
                'code' => 'VID002',
                'title' => 'The Silent Sea',
                'type' => 'video',
                'genre' => 'Sci-Fi',
                'category' => 'drama',
                'duration' => '50 menit',
                'resolution' => '1080p',
                'description' => 'Drama fiksi ilmiah bertema eksplorasi luar angkasa.',
            ],
            [
                'code' => 'REA001',
                'title' => 'One Piece',
                'type' => 'digital_reading',
                'genre' => 'Adventure',
                'reading_type' => 'manga',
                'total_pages' => 45,
                'volume' => 1,
                'description' => 'Manga petualangan bajak laut.',
            ],
            [
                'code' => 'REA002',
                'title' => 'The Beginning After The End',
                'type' => 'digital_reading',
                'genre' => 'Fantasy',
                'reading_type' => 'light_novel',
                'total_pages' => 320,
                'volume' => 1,
                'description' => 'Light novel bergenre fantasy.',
            ],
        ];

        foreach ($mediaItems as $attributes) {
            Media::updateOrCreate(['code' => $attributes['code']], $attributes);
        }

        // Koleksi awal kosong agar endpoint attach/detach bisa didemokan secara langsung.
        $user->collection()->detach();

        $this->call(CreatorSeeder::class);
    }
}
