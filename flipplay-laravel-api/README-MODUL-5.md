# Demo Modul 5

Jalankan di folder proyek (MySQL XAMPP aktif, database `flipplay_db`):

1. Salin `.env.example` ke `.env`, lalu `composer install`
2. `composer require php-open-source-saver/jwt-auth`
3. `php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"`
4. `php artisan key:generate` dan `php artisan jwt:secret`
5. `php artisan migrate --seed`
6. `php artisan storage:link`
7. `php artisan serve`

Creator: `creator@flipplay.test` / `password123`

Postman: import ulang koleksi di folder `postman/`, jalankan berurutan. Pada request bertanda "pilih file", pilih file di tab Body.
Request register hanya 201 sekali; ganti email jika diulang.
