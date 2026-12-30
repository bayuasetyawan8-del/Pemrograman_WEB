# FlipPlay

## Deskripsi Proyek

FlipPlay adalah aplikasi web untuk menjelajahi konten video dan bacaan digital. Aplikasi ini menyediakan katalog media, autentikasi pengguna berbasis JWT, koleksi media pengguna, serta Creator Studio untuk mengelola konten. Backend menggunakan Laravel REST API, sedangkan antarmuka web menggunakan HTML, CSS, dan JavaScript.

## Instalasi, Konfigurasi, dan Menjalankan Proyek

### Persyaratan

- PHP 8.2 atau lebih baru beserta ekstensi `pdo_mysql`
- Composer 2
- MySQL
- VS Code dengan ekstensi Live Server untuk menjalankan frontend

### Menyiapkan backend

1. Buat database MySQL bernama `flipplay_db`.
2. Buka terminal di folder proyek `flipplay-laravel-api`, lalu jalankan:

   ```powershell
   Copy-Item .env.example .env
   composer install
   ```

3. Sesuaikan koneksi database di file `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=flipplay_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat application key dan JWT secret, siapkan tabel serta data awal, lalu aktifkan penyimpanan thumbnail:

   ```powershell
   php artisan key:generate
   php artisan jwt:secret
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Jalankan backend:

   ```powershell
   php artisan serve
   ```

   Backend tersedia di `http://127.0.0.1:8000`.

### Menjalankan frontend

1. Buka folder `frontend` di VS Code.
2. Klik kanan `index.html`, lalu pilih **Open with Live Server**.
3. Buka alamat frontend yang ditampilkan Live Server. Pastikan backend tetap berjalan.
4. Jika alamat backend berubah, sesuaikan `API_BASE_URL` di `frontend/assets/js/config.js`. Jika alamat frontend berubah, sesuaikan `CORS_ALLOWED_ORIGINS` di `.env`, lalu jalankan `php artisan config:clear`.

## Fitur dan Cara Penggunaan

- **Katalog media:** Buka halaman utama untuk melihat daftar video dan bacaan digital. Gunakan pencarian, filter jenis media atau genre, dan navigasi halaman untuk menemukan konten.
- **Registrasi dan login:** Buat akun melalui halaman register, lalu login. Akun baru menggunakan role `user`; sesi login menggunakan JWT. Gunakan tombol logout untuk mengakhiri sesi.
- **Koleksi pengguna:** Endpoint API terproteksi memungkinkan pengguna melihat, menambahkan, dan menghapus media dari koleksi miliknya. Kirim JWT pada header `Authorization: Bearer <token>`:
  - `GET /api/users/{userId}/collection`
  - `POST /api/users/{userId}/collection/{mediaId}`
  - `DELETE /api/users/{userId}/collection/{mediaId}`
- **Creator Studio:** Login menggunakan akun creator, lalu buka menu Creator Studio. Creator dapat melihat, menambahkan, mengubah, dan menghapus konten serta mengunggah thumbnail. Form menyesuaikan detail untuk jenis `video` atau `digital_reading`.
- **Validasi dan akses:** Sistem menampilkan pesan validasi pada form. Creator Studio dan endpoint pengelolaan konten hanya dapat digunakan oleh akun ber-role `creator`; endpoint koleksi hanya dapat mengakses koleksi akun yang sedang login.

Akun creator awal yang dibuat oleh seeder:

| Email | Password |
|---|---|
| `creator@flipplay.test` | `password123` |

Ganti kredensial bawaan sebelum menggunakan aplikasi di lingkungan produksi.
