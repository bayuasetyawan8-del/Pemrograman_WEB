<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('flipplay:about', function (): void {
    $this->info('FlipPlay REST API — Laravel 12');
})->purpose('Menampilkan informasi singkat proyek FlipPlay.');
