<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\SiswaRepository;

$pesan = '';
$error = '';
$daftarSiswa = [];

try {
    $repo = new SiswaRepository(Database::connect());

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = $_POST['aksi'] ?? 'tambah';

        if ($aksi === 'tambah') {
            $nis = trim($_POST['nis'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $nilai = (int) ($_POST['nilai'] ?? 0);

            if ($nis === '' || $nama === '') {
                $error = 'NIS dan Nama wajib diisi.';
            } elseif ($repo->save($nis, $nama, $nilai)) {
                $pesan = "Data siswa dengan NIS {$nis} berhasil ditambahkan.";
            } else {
                $error = 'Gagal menambahkan data siswa.';
            }
        } elseif ($aksi === 'update_nilai') {
            $nis = trim($_POST['nis'] ?? '');
            $nilai = (int) ($_POST['nilai'] ?? 0);

            if ($nis !== '' && $repo->updateNilai($nis, $nilai)) {
                $pesan = "Nilai siswa dengan NIS {$nis} berhasil diperbarui.";
            } else {
                $error = 'Gagal memperbarui nilai siswa.';
            }
        } elseif ($aksi === 'hapus') {
            $nis = trim($_POST['nis'] ?? '');
            $terhapus = $nis !== '' ? $repo->delete($nis) : 0;

            if ($terhapus > 0) {
                $pesan = "Data siswa dengan NIS {$nis} berhasil dihapus.";
            } else {
                $error = 'Data siswa tidak ditemukan atau gagal dihapus.';
            }
        }
    }

    $daftarSiswa = $repo->findAll();
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Pertemuan 11 PDO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 820px;
            margin: 32px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        .identitas {
            background: #f4f6f8;
            padding: 12px 16px;
            border-left: 4px solid #1b5e20;
            margin-bottom: 20px;
        }
        .alert-sukses {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .alert-error {
            background: #ffebee;
            color: #b71c1c;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        form.form-tambah {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
            padding: 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        form.form-tambah input {
            padding: 8px 10px;
            border: 1px solid #bbb;
            border-radius: 4px;
        }
        button {
            padding: 8px 14px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            background: #1b5e20;
            color: #fff;
        }
        button.btn-hapus {
            background: #c62828;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
        .inline-form {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }
        .inline-form input[type="number"] {
            width: 70px;
            padding: 4px 6px;
        }
    </style>
</head>
<body>
    <h1>Manajemen Data Siswa (PDO &amp; Repository)</h1>

    <div class="identitas">
        <strong>Nama:</strong> Nia Monika Putri<br>
        <strong>NIM:</strong> 24.24.029898<br>
        <strong>Program Studi:</strong> Pendidikan Teknologi Informasi, Fakultas Bahasa Ilmu Pengetahuan dan Teknologi, Universitas Muhammadiyah Palangkaraya
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert-sukses"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h2>Form Tambah Data Siswa</h2>
    <form class="form-tambah" method="POST" action="">
        <input type="hidden" name="aksi" value="tambah">
        <input type="text" name="nis" placeholder="NIS (maks 10)" maxlength="10" required>
        <input type="text" name="nama" placeholder="Nama Siswa" maxlength="100" required>
        <input type="number" name="nilai" placeholder="Nilai" min="0" max="100" required>
        <button type="submit">Simpan Data</button>
    </form>

    <h2>Daftar Data Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarSiswa)): ?>
                <tr>
                    <td colspan="5">Belum ada data siswa.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $index => $siswa): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars((string) $siswa['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $siswa['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $siswa['nilai'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form class="inline-form" method="POST" action="">
                                <input type="hidden" name="aksi" value="update_nilai">
                                <input type="hidden" name="nis" value="<?= htmlspecialchars((string) $siswa['nis'], ENT_QUOTES, 'UTF-8') ?>">
                                <input type="number" name="nilai" value="<?= (int) $siswa['nilai'] ?>" min="0" max="100" required>
                                <button type="submit">Update</button>
                            </form>

                            <form class="inline-form" method="POST" action="" onsubmit="return confirm('Hapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="nis" value="<?= htmlspecialchars((string) $siswa['nis'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <p style="margin-top: 20px;">
        <a href="test_sql_injection.php">Buka Halaman Uji Coba SQL Injection vs PDO Prepared Statement</a>
    </p>
</body>
</html>
