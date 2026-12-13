# Tugas Pertemuan 10 - REST API Buku

Mata Kuliah: Pengembangan Sistem Backend

## Daftar File
- `config/Database.php` : Konfigurasi koneksi ke database MySQL menggunakan PDO
- `models/Buku.php` : Model untuk operasi CRUD pada tabel buku
- `auth.php` : Validasi autentikasi API Key dan Bearer Token
- `buku.php` : Endpoint utama REST API untuk resource buku
- `login.php` : Endpoint autentikasi login pengguna
- `database.sql` : Skema database, tabel, dan data awal
- `postman_collection.json` : Koleksi pengujian endpoint untuk Postman

## Cara Menjalankan
1. Pindahkan folder proyek ke dalam direktori `htdocs` pada XAMPP.
2. Jalankan layanan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka phpMyAdmin, buat database bernama `db_perpustakaan`, lalu impor file `database.sql`.
4. Gunakan akun bawaan berikut untuk melakukan login: username `admin` dan password `password`.
5. Impor file `postman_collection.json` ke dalam aplikasi Postman untuk menguji seluruh endpoint.

## Pengujian dengan cURL

1. Mengambil seluruh data buku (GET):
`curl -i http://localhost/api-buku/buku.php -H "X-API-Key: abc123"`

2. Menambahkan data buku baru (POST):
`curl -i -X POST http://localhost/api-buku/buku.php -H "Content-Type: application/json" -H "Authorization: Bearer <token>" -d '{"judul":"Design Patterns","penulis":"Erich Gamma","tahun":1994}'`

3. Menghapus data buku (DELETE):
`curl -i -X DELETE "http://localhost/api-buku/buku.php?id=1" -H "Authorization: Bearer <token>"`

## Hasil Pengujian

| No | Skenario | Hasil Diharapkan | Hasil Aktual |
| :---: | :--- | :--- | :--- |
| 1 | GET semua data buku dengan API Key | Status 200 OK, menampilkan daftar seluruh buku | Berhasil (200 OK) |
| 2 | GET detail buku dengan `id=1` | Status 200 OK, menampilkan detail buku ID 1 | Berhasil (200 OK) |
| 3 | GET detail buku dengan `id=999` (tidak ada) | Status 404 Not Found, pesan error JSON | Berhasil (404 Not Found) |
| 4 | GET data buku tanpa menyertakan API Key | Status 401 Unauthorized | Berhasil (401 Unauthorized) |
| 5 | POST login menggunakan akun `admin` | Status 200 OK, menghasilkan Bearer Token | Berhasil (200 OK) |
| 6 | POST tambah buku baru dengan data lengkap | Status 201 Created | Berhasil (201 Created) |
| 7 | POST tambah buku tanpa mengisi judul | Status 400 Bad Request | Berhasil (400 Bad Request) |
| 8 | POST tambah buku dengan tahun bukan 4 digit | Status 422 Unprocessable Entity | Berhasil (422 Unprocessable Entity) |
| 9 | PUT mengubah data buku `id=1` | Status 200 OK, data buku diperbarui | Berhasil (200 OK) |
| 10 | DELETE menghapus data buku `id=1` | Status 200 OK, data buku dihapus | Berhasil (200 OK) |
| 11 | POST tambah buku tanpa Bearer Token | Status 401 Unauthorized | Berhasil (401 Unauthorized) |
| 12 | Request menggunakan method `PATCH` | Status 405 Method Not Allowed | Berhasil (405 Method Not Allowed) |
