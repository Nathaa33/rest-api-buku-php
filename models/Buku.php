<?php
class Buku {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function semua(): array {
        return $this->db->query("SELECT * FROM buku")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cari(int $id) {
        $st = $this->db->prepare("SELECT * FROM buku WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah(array $d): int {
        $st = $this->db->prepare("INSERT INTO buku (judul, penulis, tahun) VALUES (?, ?, ?)");
        $st->execute([$d['judul'], $d['penulis'], (int) $d['tahun']]);
        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, array $d): bool {
        $st = $this->db->prepare("UPDATE buku SET judul = ?, penulis = ?, tahun = ? WHERE id = ?");
        return $st->execute([$d['judul'], $d['penulis'], (int) $d['tahun'], $id]);
    }

    public function hapus(int $id): bool {
        $st = $this->db->prepare("DELETE FROM buku WHERE id = ?");
        return $st->execute([$id]);
    }
}
