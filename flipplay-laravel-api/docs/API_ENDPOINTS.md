# Dokumentasi Endpoint API FlipPlay

Base URL lokal: `http://127.0.0.1:8000/api`

Semua request frontend mengirim header `Accept: application/json`. Request yang membutuhkan autentikasi mengirim `Authorization: Bearer <JWT>`.

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/auth/register` | Tidak | Publik | Mendaftarkan akun baru. Role akun baru otomatis `user`. |
| POST | `/auth/login` | Tidak | Publik | Memeriksa email dan password, lalu mengembalikan JWT serta data pengguna. |
| GET | `/auth/me` | JWT | User / Creator | Mengambil informasi akun yang sedang login. |
| POST | `/auth/logout` | JWT | User / Creator | Logout dan memasukkan token ke blacklist. |
| GET | `/media` | Tidak | Publik | Menampilkan katalog media dengan pagination; mendukung filter `search`, `type`, dan `genre`. |
| GET | `/media/{media}` | Tidak | Publik | Menampilkan detail media. |
| GET | `/creator/media` | JWT | Creator | Menampilkan daftar media untuk Creator Studio. |
| POST | `/creator/media` | JWT | Creator | Membuat media baru; dapat menyertakan file `thumbnail` melalui `multipart/form-data`. |
| GET | `/creator/media/{media}` | JWT | Creator | Menampilkan detail media dari Creator Studio. |
| PUT / PATCH | `/creator/media/{media}` | JWT | Creator | Memperbarui media. Untuk upload multipart dari frontend, gunakan POST dengan field `_method=PATCH`. |
| DELETE | `/creator/media/{media}` | JWT | Creator | Menghapus media dan file thumbnail terkait. |
| GET | `/users/{user}` | JWT | Akun sendiri | Melihat ringkasan akun milik pengguna yang sedang login. |
| GET | `/users/{user}/collection` | JWT | Akun sendiri | Melihat koleksi media milik pengguna yang sedang login. |
| POST | `/users/{user}/collection/{media}` | JWT | Akun sendiri | Menambahkan media ke koleksi pengguna. |
| DELETE | `/users/{user}/collection/{media}` | JWT | Akun sendiri | Menghapus media dari koleksi pengguna. |

## Format respons yang digunakan frontend

- Login mengembalikan `message`, `token`, `token_type`, `expires_in`, dan `data` (profil pengguna). Role dibaca dari `data.role`.
- Registrasi mengembalikan `message` dan `data` (profil pengguna). Registrasi tidak otomatis memberikan token.
- Endpoint daftar media mengembalikan `data` sebagai array media serta `links` dan `meta` untuk pagination.
- Data media mencakup `id`, `code`, `title`, `type`, `genre`, detail sesuai jenis, `description`, dan `thumbnail_url` jika thumbnail tersedia.
- Validasi gagal mengembalikan HTTP `422` dan objek `errors` per field.
- Token tidak valid/kedaluwarsa mengembalikan HTTP `401`; role yang tidak berhak mengembalikan HTTP `403`.

## Postman

Import koleksi `postman/FlipPlay-Laravel-API.postman_collection.json` ke Postman. Gunakan koleksi tersebut untuk memverifikasi endpoint backend secara langsung. Base URL collection dapat diarahkan ke `http://127.0.0.1:8000/api`.
