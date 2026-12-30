<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        // forceFill karena role sengaja tidak ada di $fillable.
        User::firstOrNew(['email' => 'creator@flipplay.test'])->forceFill([
            'code' => 'CRT001',
            'name' => 'Creator FlipPlay',
            'password' => 'password123',
            'role' => 'creator',
        ])->save();
    }
}
