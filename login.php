<?php
header("Content-Type: application/json; charset=UTF-8");

require 'config/Database.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, ['error' => 'Method tidak diizinkan']);
}

$body = json_decode(file_get_contents('php://input'), true) ?? [];

if (empty($body['username']) || empty($body['password'])) {
    sendResponse(400, ['error' => 'Username dan password wajib diisi']);
}

try {
    $pdo = (new Database())->connect();
    $st = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $st->execute([$body['username']]);
    $u = $st->fetch(PDO::FETCH_ASSOC);

    if (!$u || !password_verify($body['password'], $u['password'])) {
        sendResponse(401, ['error' => 'Login gagal, username atau password salah']);
    }

    $token = bin2hex(random_bytes(32));
    $stToken = $pdo->prepare(
        "INSERT INTO api_tokens (token, user_id, expired_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))"
    );
    $stToken->execute([$token, $u['id']]);

    sendResponse(200, [
        'pesan' => 'Login berhasil',
        'token' => $token,
        'expired_in' => '1 jam'
    ]);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
