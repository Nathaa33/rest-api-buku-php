# Tugas Pertemuan 10 - REST API Buku

Mata Kuliah: Pengembangan Sistem Backend

## Daftar File

- config/Database.php (koneksi ke database MySQL)
- models/Buku.php (query CRUD tabel buku)
- auth.php (cek API Key dan Bearer Token)
- buku.php (endpoint utama CRUD buku)
- login.php (endpoint login user)
- database.sql (file import database dan tabel)
- postman_collection.json (file koleksi request Postman)

## Cara Menjalankan

1. Pindahkan folder ini ke dalam folder htdocs di XAMPP.
2. Nyalakan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, buat database `db_perpustakaan`, lalu import file `database.sql`.
4. Akun default untuk login: username `admin`, password `password`.
5. Import file `postman_collection.json` ke Postman buat ngetes endpoint-nya.

## Perintah cURL yang Dipakai

1. Cek semua data buku (GET):
   `curl -i http://localhost/api-buku/buku.php -H "X-API-Key: abc123"`

2. Tambah data buku (POST):
   `curl -i -X POST http://localhost/api-buku/buku.php -H "Content-Type: application/json" -H "Authorization: Bearer <token>" -d '{"judul":"Design Patterns","penulis":"Erich Gamma","tahun":1994}'`

3. Hapus data buku (DELETE):
   `curl -i -X DELETE "http://localhost/api-buku/buku.php?id=1" -H "Authorization: Bearer <token>"`

## Hasil Pengujian

| No | Skenario | Hasil Diharapkan | Hasil Aktual |
| 1 | GET semua data buku pakai API Key | Status 200 OK, muncul semua data buku | Berhasil (200 OK) |
| 2 | GET buku dengan id=1 | Status 200 OK, muncul detail buku id 1 | Berhasil (200 OK) |
| 3 | GET buku dengan id=999 (tidak ada) | Status 404 Not Found | Berhasil (404 Not Found) |
| 4 | GET buku tanpa API Key | Status 401 Unauthorized | Berhasil (401 Unauthorized) |
| 5 | POST login pakai akun admin | Status 200 OK, dapat token | Berhasil (200 OK) |
| 6 | POST tambah buku baru (data lengkap) | Status 201 Created | Berhasil (201 Created) |
| 7 | POST tambah buku tanpa judul | Status 400 Bad Request | Berhasil (400 Bad Request) |
| 8 | POST tambah buku tahun bukan 4 digit | Status 422 Unprocessable Entity | Berhasil (422) |
| 9 | PUT edit data buku id=1 | Status 200 OK, data terupdate | Berhasil (200 OK) |
| 10 | DELETE hapus data buku id=1 | Status 200 OK, data terhapus | Berhasil (200 OK) |
| 11 | POST tambah buku tanpa Bearer Token | Status 401 Unauthorized | Berhasil (401 Unauthorized) |
| 12 | Request pakai method PATCH | Status 405 Method Not Allowed | Berhasil (405) |
