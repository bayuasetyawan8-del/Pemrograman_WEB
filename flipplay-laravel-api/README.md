# FlipPlay — Modul 6 Pemrograman Web

Project ini melanjutkan backend Laravel FlipPlay dari Modul 5 dan menambahkan frontend JavaScript murni sesuai ketentuan Demo Modul 6. Frontend berkomunikasi dengan REST API Laravel melalui `fetch`, menggunakan JWT, menyesuaikan tampilan berdasarkan role, serta mendukung pengelolaan konten dan upload thumbnail.

## 1. Fitur yang diimplementasikan

### Frontend pengguna
- Halaman katalog menampilkan media yang diambil dari `GET /api/media`.
- Pencarian judul, filter jenis media dan genre, serta pagination dari respons API.
- Halaman register dan login.
- JWT dan role disimpan di `localStorage` setelah login berhasil.
- Token otomatis dilampirkan ke request protected melalui fungsi terpusat `apiFetch`.
- Status login ditampilkan pada navigasi; menu Creator Studio hanya tampil untuk role `creator`.
- Logout memanggil endpoint `/api/auth/logout` dan tetap menghapus token di sisi frontend.

### Creator Studio
- Route guard memeriksa token dan role melalui `/api/auth/me`.
- Akun tanpa login dialihkan ke halaman login; akun dengan role `user` dialihkan ke halaman utama.
- Menampilkan daftar konten dari `GET /api/creator/media`.
- Creator dapat menambah, mengubah, dan menghapus konten.
- Form menyesuaikan field dengan jenis `video` atau `digital_reading`.
- Upload thumbnail memakai `FormData`. Update file memakai method spoofing `_method=PATCH`.
- Thumbnail yang tersedia ditampilkan memakai `thumbnail_url` dari API.

### Penanganan request dan dokumentasi
- `apiFetch` memusatkan base URL, header `Accept`, JWT, parsing JSON, dan penanganan status HTTP.
- Loading state ditampilkan saat data diambil atau dikirim; tombol submit dinonaktifkan selama request.
- Error validasi HTTP 422 ditampilkan pada field terkait; respons 401 dan 403 ditangani tanpa membuat halaman crash.
- Base URL frontend berada di satu tempat: `frontend/assets/js/config.js`.
- Tersedia `.env.example`, README, dokumentasi endpoint, dan Postman Collection.
- CORS backend dibatasi ke origin frontend lokal umum dan dapat diubah melalui `CORS_ALLOWED_ORIGINS`.

## 2. Struktur folder

```text
flipplay-laravel-api/
├── app/                         # Backend Laravel: controller, model, request, resource, middleware
├── bootstrap/
├── config/
│   └── cors.php                 # CORS berdasarkan environment variable
├── database/
│   ├── migrations/
│   └── seeders/                 # Akun demo user, creator, dan contoh media
├── docs/
│   └── API_ENDPOINTS.md         # Method, endpoint, Auth, Role, dan deskripsi
├── frontend/
│   ├── index.html               # Katalog utama
│   ├── login.html
│   ├── register.html
│   ├── creator.html             # Creator Studio
│   └── assets/
│       ├── css/styles.css
│       └── js/                  # apiFetch, konfigurasi, auth, katalog, Creator Studio
├── postman/
│   └── FlipPlay-Laravel-API.postman_collection.json
├── routes/api.php
├── .env.example
└── README.md
```

## 3. Persiapan backend

Pastikan PHP 8.2+, Composer 2, ekstensi `pdo_mysql`, dan MySQL (misalnya dari XAMPP) tersedia.

1. Buka terminal VS Code pada folder `flipplay-laravel-api` (folder yang berisi `artisan` dan `composer.json`).
2. Buat database MySQL bernama `flipplay_db` melalui phpMyAdmin.
3. Salin file environment:

   **PowerShell**
   ```powershell
   Copy-Item .env.example .env
   ```

   **macOS / Linux**
   ```bash
   cp .env.example .env
   ```

4. Pastikan konfigurasi database di `.env` sesuai MySQL lokal:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=flipplay_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Instal dependency Laravel:
   ```bash
   composer install
   ```
6. Backend pada ZIP ini menggunakan JWT guard `api`, tetapi package JWT tidak tercantum pada `composer.json`/`composer.lock` yang disertakan. Jalankan perintah berikut satu kali untuk memasang package yang digunakan oleh kode Modul 5:
   ```bash
   composer require php-open-source-saver/jwt-auth
   ```
7. Publish konfigurasi JWT, lalu buat application key dan secret JWT:
   ```bash
   php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
   php artisan key:generate
   php artisan jwt:secret
   ```
8. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
9. Buat symbolic link agar thumbnail pada disk public dapat diakses melalui URL:
   ```bash
   php artisan storage:link
   ```
10. Bersihkan konfigurasi cache dan jalankan backend:
    ```bash
    php artisan config:clear
    php artisan serve
    ```

Backend berjalan pada `http://127.0.0.1:8000`. Periksa `http://127.0.0.1:8000/up` untuk memastikan server Laravel aktif.

> Jika package JWT sudah terpasang pada komputer dari pengerjaan Modul 5, periksa `composer.json` project lokal terlebih dahulu. Jangan menjalankan `composer require` berulang kali bila package sudah tercatat sebagai dependency.

## 4. Menjalankan frontend

Frontend menggunakan HTML, CSS, dan JavaScript module tanpa framework/build tool.

1. Buka folder `frontend` di VS Code.
2. Jalankan `index.html` menggunakan ekstensi **Live Server** (disarankan port `5500`). Jangan membuka HTML melalui `file://`.
3. Buka alamat seperti `http://127.0.0.1:5500`.
4. Pastikan backend Laravel tetap berjalan pada port `8000`.
5. Bila alamat backend berbeda, ubah satu baris `API_BASE_URL` pada `frontend/assets/js/config.js`.
6. Bila frontend menggunakan port/domain berbeda, sesuaikan `CORS_ALLOWED_ORIGINS` pada `.env` backend, kemudian jalankan:
   ```bash
   php artisan config:clear
   ```

Contoh konfigurasi frontend lokal:
```js
export const API_BASE_URL = 'http://127.0.0.1:8000/api';
```

## 5. Akun demo

Akun berikut dibuat oleh seeder. Password keduanya adalah `password123`.

| Role | Email | Password | Hak akses |
|---|---|---|---|
| User | `bayu@flipplay.test` | `password123` | Melihat katalog sebagai pengguna login |
| Creator | `creator@flipplay.test` | `password123` | Mengakses Creator Studio dan mengelola media |

Registrasi melalui frontend akan selalu membuat akun dengan role `user`. Role `creator` tidak dapat dipilih atau ditentukan dari form register karena backend menetapkan role tersebut secara default.

## 6. Alur pengujian sesuai Modul 6

1. Buka katalog tanpa login dan pastikan data media berasal dari API.
2. Daftar akun baru, lalu login menggunakan akun tersebut. Pastikan token tersimpan dan menu Creator Studio tidak terlihat.
3. Coba buka `creator.html` secara langsung dengan akun role `user`. Sistem harus menghapus sesi user dan mengalihkan pengguna ke halaman login dengan pesan bahwa Creator Studio hanya untuk role `creator`.
4. Logout, lalu login menggunakan `creator@flipplay.test`.
5. Pastikan menu Creator Studio tampil dan halaman Creator Studio dapat dibuka.
6. Tambahkan media video atau digital reading. Coba juga data yang tidak valid untuk melihat pesan validasi per field.
7. Pilih thumbnail JPG/PNG/WEBP dan simpan. Pastikan konten baru muncul dan thumbnail ditampilkan melalui URL API.
8. Edit konten (dengan atau tanpa thumbnail baru), lalu hapus satu konten uji.
9. Di DevTools browser, hapus item `token` dari Local Storage. Coba melakukan aksi protected; pengguna harus diarahkan ke login dengan pesan sesi berakhir.
10. Login kembali lalu logout. Setelah logout, token harus hilang dari Local Storage dan akses protected ditolak.

## 7. Pengujian backend dan Postman

- Import `postman/FlipPlay-Laravel-API.postman_collection.json` ke Postman untuk pengujian endpoint secara terpisah.
- Dokumentasi method, endpoint, kebutuhan autentikasi, role, dan fungsi endpoint tersedia di `docs/API_ENDPOINTS.md`.
- Jalankan pengujian Laravel dengan:
  ```bash
  php artisan test
  ```

## 8. Catatan implementasi

- Respons login pada backend project ini memakai properti `data` untuk profil pengguna, bukan `user`. Frontend membaca `data.role` dari respons aktual tersebut.
- Daftar media menggunakan Laravel API Resource dan pagination, sehingga frontend membaca array dari `response.data` dan navigasi dari `response.meta`.
- `StoreMediaRequest` dan `UpdateMediaRequest` membatasi validasi field sesuai jenis media. Frontend menampilkan field video atau digital reading sesuai pilihan jenisnya.
- PHP tidak mem-parsing `multipart/form-data` pada request PATCH secara native. Karena itu update thumbnail dikirim sebagai POST dengan field `_method=PATCH`, kemudian diproses Laravel sebagai PATCH.
- Menyembunyikan menu di frontend hanya untuk pengalaman pengguna. Pemeriksaan role pada backend (`role:creator`) tetap menjadi proteksi utama.
- Token JWT disimpan pada `localStorage` mengikuti pola wajib praktikum. Untuk aplikasi produksi, pertimbangkan mitigasi XSS dan pola penyimpanan token yang lebih aman.

---

Project ini mempertahankan backend dari pengerjaan Modul 5 dan menambahkan frontend/dokumentasi untuk memenuhi ketentuan Demo Modul 6 halaman 28–30.
