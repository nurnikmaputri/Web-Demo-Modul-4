#  FlipPlay

<p align="center">
  <strong>Platform Katalog Media Hiburan Berbasis Web</strong>
</p>

<p align="center">
  Aplikasi untuk menjelajahi, mencari, dan mengelola katalog anime, manga, drama, dan light novel.
</p>

<p align="center">
  <a href="https://github.com/nurnikmaputri/Web-Demo-Modul-4">GitHub Repository</a>
</p>

---

## Tentang Project

**FlipPlay** merupakan aplikasi katalog media hiburan berbasis web yang dikembangkan menggunakan Laravel dan MySQL.

Aplikasi ini menyediakan informasi berbagai jenis media hiburan, seperti anime, manga, drama, dan light novel. Pengguna dapat melihat daftar konten, mencari berdasarkan judul, serta melakukan filter berdasarkan tipe dan genre.

FlipPlay juga memiliki sistem autentikasi menggunakan JSON Web Token (JWT) dan pembagian hak akses berdasarkan role, yaitu User dan Creator.

## ✨ Fitur Aplikasi

### 1. Authentication
- Registrasi akun baru.
- Login dan logout.
- Autentikasi menggunakan JSON Web Token (JWT).
- Melihat informasi profil pengguna.
- Penyimpanan token autentikasi pada sisi frontend.

### 2. Role Management

FlipPlay memiliki dua jenis role pengguna:

| Role | Hak Akses |
|---|---|
| User | Melihat, mencari, dan memfilter konten. |
| Creator | Mengelola konten melalui Creator Studio. |

### 3. Media Management
- Menampilkan seluruh daftar konten.
- Melihat detail konten.
- Mencari konten berdasarkan judul.
- Filter berdasarkan tipe konten.
- Filter berdasarkan genre.
- Menambahkan konten baru.
- Mengedit informasi konten.
- Menghapus konten.
- Mengunggah gambar untuk konten.

### 4. Creator Studio

Creator Studio merupakan halaman khusus creator untuk mengelola katalog media.

Fitur yang tersedia:
- Tambah konten.
- Edit konten.
- Hapus konten.
- Upload gambar.
- Validasi input dan judul duplikat.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel | Backend dan REST API |
| PHP | Bahasa pemrograman backend |
| MySQL | Database |
| HTML | Struktur halaman |
| CSS | Tampilan dan desain |
| JavaScript | Interaksi frontend dan komunikasi API |
| JWT | Autentikasi pengguna |
| Postman | Pengujian API |

## Jenis Konten

FlipPlay mendukung beberapa kategori media:

- Anime
- Manga
- Drama
- Light Novel

## 🔗 API Endpoints

Base URL:

```text
http://127.0.0.1:8000/api
```

### Authentication

| Method | Endpoint | Deskripsi | Akses |
|---|---|---|---|
| POST | `/auth/register` | Registrasi pengguna | Public |
| POST | `/auth/login` | Login pengguna | Public |
| POST | `/auth/logout` | Logout pengguna | Authenticated |
| GET | `/auth/me` | Mendapatkan profil pengguna | Authenticated |

### Media

| Method | Endpoint | Deskripsi | Akses |
|---|---|---|---|
| GET | `/media` | Menampilkan seluruh konten | Public |
| GET | `/media/{id}` | Menampilkan detail konten | Public |
| POST | `/media` | Menambahkan konten | Creator |
| PUT/PATCH | `/media/{id}` | Mengedit konten | Creator |
| DELETE | `/media/{id}` | Menghapus konten | Creator |

### Contoh Query Parameter

Pencarian berdasarkan judul:

```text
GET /api/media?search=Naruto
```

Filter berdasarkan tipe:

```text
GET /api/media?type=anime
```

Filter berdasarkan genre:

```text
GET /api/media?genre=Action
```

**Catatan:** Endpoint yang memerlukan autentikasi menggunakan Bearer Token JWT pada header Authorization. Pengelolaan konten hanya dapat dilakukan oleh creator.

## Instalasi dan Konfigurasi

### Persyaratan

Pastikan perangkat sudah memiliki:
- PHP.
- Composer.
- MySQL.
- Git.

### 1. Clone Repository

```bash
git clone https://github.com/nurnikmaputri/Web-Demo-Modul-4.git
```

### 2. Masuk ke Folder Project

```bash
cd Web-Demo-Modul-4
```

### 3. Install Dependency

```bash
composer install
```

### 4. Buat File Environment

Salin `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Konfigurasi Database

Buat database dengan nama:

```text
flipplay_db
```

Kemudian sesuaikan konfigurasi pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Generate JWT Secret

```bash
php artisan jwt:secret
```

Jalankan perintah ini jika package JWT sudah terpasang dan konfigurasi secret belum tersedia.

### 8. Jalankan Migration

```bash
php artisan migrate
```

### 9. Hubungkan Storage

```bash
php artisan storage:link
```

### 10. Jalankan Laravel

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Pengujian Aplikasi

Pengujian dilakukan menggunakan aplikasi FlipPlay dan Postman.

Pengujian meliputi:

1. Registrasi akun pengguna.
2. Login dan logout.
3. Pengambilan data seluruh konten.
4. Pengambilan detail konten.
5. Pencarian berdasarkan judul.
6. Filter berdasarkan tipe dan genre.
7. Penambahan konten oleh creator.
8. Pengeditan konten oleh creator.
9. Penghapusan konten oleh creator.
10. Validasi input dan judul duplikat.
11. Pengujian pembatasan akses berdasarkan role.

## Keamanan dan Hak Akses

FlipPlay menerapkan autentikasi JWT untuk endpoint yang membutuhkan login.

Pembatasan hak akses dilakukan berdasarkan role pengguna:

- User tidak dapat mengelola konten.
- Creator dapat mengakses fitur pengelolaan konten.
- Endpoint tambah, edit, dan hapus dilindungi middleware autentikasi dan role.

## Informasi Project

| Keterangan | Detail |
|---|---|
| Nama Project | FlipPlay |
| Jenis Aplikasi | Web Application |
| Backend | Laravel |
| Database | MySQL |
| Authentication | JWT |
| Repository | [Web-Demo-Modul-4](https://github.com/nurnikmaputri/Web-Demo-Modul-4) |
| Kegiatan | Demo Modul 6 Praktikum Pemrograman Web |

## Developer

Project ini dikembangkan sebagai bagian dari kegiatan Praktikum Pemrograman Web.

---

**FlipPlay — Explore Your Favorite Media!**
