<?php

namespace App\Repositories;

use PDO;

class SiswaRepository
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM siswa ORDER BY nama')
            ->fetchAll();
    }

    public function findByNis(string $nis): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE nis = :nis');
        $stmt->execute(['nis' => $nis]);

        return $stmt->fetch() ?: null;
    }

    public function save(string $nis, string $nama, int $nilai): bool
    {
        $sql = 'INSERT INTO siswa (nis, nama, nilai)
                VALUES (:nis, :nama, :nilai)';

        return $this->db->prepare($sql)
            ->execute(compact('nis', 'nama', 'nilai'));
    }

    public function updateNilai(string $nis, int $nilai): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE siswa SET nilai = :nilai WHERE nis = :nis'
        );

        return $stmt->execute(compact('nilai', 'nis'));
    }

    public function delete(string $nis): int
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE nis = :nis');
        $stmt->execute(['nis' => $nis]);

        return $stmt->rowCount();
    }
}
