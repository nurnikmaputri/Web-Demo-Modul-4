# FlipPlay API Documentation

Dokumentasi REST API untuk aplikasi FlipPlay.

## Base URL

```text
http://127.0.0.1:8000/api
```

## 1. Authentication

### Register

Mendaftarkan akun baru.

- Method: `POST`
- Endpoint: `/auth/register`
- Akses: Public

Request Body:

```json
{
  "name": "Nama Pengguna",
  "email": "user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login

Melakukan autentikasi pengguna.

- Method: `POST`
- Endpoint: `/auth/login`
- Akses: Public

Request Body:

```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

Response berhasil:
- Status: `200 OK`
- Mengembalikan informasi pengguna dan JWT token.

### Logout

Mengakhiri sesi autentikasi.

- Method: `POST`
- Endpoint: `/auth/logout`
- Akses: Authenticated

Header:

```text
Authorization: Bearer {token}
```

### Get Current User

Mendapatkan informasi pengguna yang sedang login.

- Method: `GET`
- Endpoint: `/auth/me`
- Akses: Authenticated

Header:

```text
Authorization: Bearer {token}
```

## 2. Media

### Get All Media

Menampilkan daftar seluruh konten.

- Method: `GET`
- Endpoint: `/media`
- Akses: Public

Contoh:

```text
GET /api/media
```

### Search Media

Mencari konten berdasarkan judul.

Contoh:

```text
GET /api/media?search=Naruto
```

### Filter Media by Type

Memfilter konten berdasarkan tipe.

Contoh:

```text
GET /api/media?type=anime
```

### Filter Media by Genre

Memfilter konten berdasarkan genre.

Contoh:

```text
GET /api/media?genre=Action
```

### Get Media Detail

Menampilkan detail konten berdasarkan ID.

- Method: `GET`
- Endpoint: `/media/{id}`
- Akses: Public

Contoh:

```text
GET /api/media/7
```

### Create Media

Menambahkan konten baru.

- Method: `POST`
- Endpoint: `/media`
- Akses: Creator

Header:

```text
Authorization: Bearer {token}
```

Gunakan `multipart/form-data` dengan field:

| Field | Tipe |
|---|---|
| title | Text |
| type | Text |
| genre | Text |
| description | Text |
| image | File (opsional) |

Pilihan type:
- anime
- manga
- drama
- light novel

### Update Media

Mengedit konten berdasarkan ID.

- Method: `PUT` atau `PATCH`
- Endpoint: `/media/{id}`
- Akses: Creator

Header:

```text
Authorization: Bearer {token}
```

Field yang dikirim mengikuti format Create Media. Untuk upload gambar pada request edit, gunakan `POST` dengan field `_method=PUT` jika diperlukan oleh Laravel.

### Delete Media

Menghapus konten berdasarkan ID.

- Method: `DELETE`
- Endpoint: `/media/{id}`
- Akses: Creator

Header:

```text
Authorization: Bearer {token}
```

## 3. Authentication dan Authorization

FlipPlay menggunakan JWT untuk autentikasi.

Terdapat dua role:

| Role | Hak Akses |
|---|---|
| user | Melihat, mencari, dan memfilter konten |
| creator | Mengelola konten melalui Creator Studio |

Endpoint pengelolaan konten hanya dapat diakses oleh creator yang sudah login.

## 4. HTTP Response

| Status Code | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 401 | Belum terautentikasi |
| 403 | Tidak memiliki hak akses |
| 404 | Data tidak ditemukan |
| 422 | Validasi gagal |
| 500 | Kesalahan server |
