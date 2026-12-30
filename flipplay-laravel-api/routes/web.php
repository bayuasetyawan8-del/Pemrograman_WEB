<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'application' => 'FlipPlay REST API',
        'version' => '1.0.0',
        'api_base_url' => url('/api'),
        'health' => url('/up'),
        'documentation' => 'Baca README.md untuk daftar endpoint dan contoh request.',
    ]);
});
