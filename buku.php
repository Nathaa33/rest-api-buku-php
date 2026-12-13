<?php
header("Content-Type: application/json; charset=UTF-8");

require 'config/Database.php';
require 'models/Buku.php';
require 'auth.php';

function validasiBuku(array $b): void {
    foreach (['judul', 'penulis'] as $f) {
        if (!isset($b[$f]) || trim((string) $b[$f]) === '') {
            sendResponse(400, ['error' => "$f wajib diisi"]);
        }
    }

    if (!isset($b['tahun']) || !preg_match('/^\d{4}$/', (string) $b['tahun'])) {
        sendResponse(422, ['error' => 'Tahun harus berupa 4 digit angka']);
    }
}

function handleGet(Buku $buku, ?int $id): void {
    if ($id === null) {
        sendResponse(200, $buku->semua());
    }
    $row = $buku->cari($id);
    if ($row) {
        sendResponse(200, $row);
    }
    sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
}

function handlePost(Buku $buku, array $b): void {
    validasiBuku($b);
    $newId = $buku->tambah($b);
    sendResponse(201, ['id' => $newId, 'pesan' => 'Data buku dibuat']);
}

function handlePut(Buku $buku, ?int $id, array $b): void {
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
    }
    validasiBuku($b);
    $buku->ubah($id, $b);
    sendResponse(200, ['pesan' => 'Data buku diubah']);
}

function handleDelete(Buku $buku, ?int $id): void {
    if (!$id || !$buku->cari($id)) {
        sendResponse(404, ['error' => 'Data buku tidak ditemukan']);
    }
    $buku->hapus($id);
    sendResponse(200, ['pesan' => 'Data buku dihapus']);
}

try {
    $pdo  = (new Database())->connect();
    $buku = new Buku($pdo);
    $id   = isset($_GET['id']) ? (int) $_GET['id'] : null;
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            authApiKey();
            handleGet($buku, $id);
            break;
        case 'POST':
            authToken($pdo);
            handlePost($buku, $body);
            break;
        case 'PUT':
            authToken($pdo);
            handlePut($buku, $id, $body);
            break;
        case 'DELETE':
            authToken($pdo);
            handleDelete($buku, $id);
            break;
        default:
            sendResponse(405, ['error' => 'Method tidak diizinkan']);
    }
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
