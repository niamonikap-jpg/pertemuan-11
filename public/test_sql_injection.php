<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\SiswaRepository;

$inputNis = $_GET['nis'] ?? "' OR '1'='1";
$hasilRentan = [];
$hasilAman = null;
$sqlRentan = '';
$error = '';

try {
    $pdo = Database::connect();
    $repo = new SiswaRepository($pdo);

    // 1. Versi RENTAN (jangan dipakai di produksi)
    $sqlRentan = "SELECT * FROM siswa WHERE nis = '{$inputNis}'";
    $hasilRentan = $pdo->query($sqlRentan)->fetchAll();

    // 2. Versi AMAN (prepared statement melalui Repository)
    $hasilAman = $repo->findByNis($inputNis);
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uji SQL Injection vs PDO - Pertemuan 11</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 820px;
            margin: 32px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        code, pre {
            background: #f4f4f4;
            padding: 8px 12px;
            border-radius: 4px;
            display: block;
            overflow-x: auto;
        }
        .box {
            border: 1px solid #ddd;
            padding: 14px;
            border-radius: 6px;
            margin-top: 16px;
        }
        .rentan {
            border-left: 4px solid #c62828;
        }
        .aman {
            border-left: 4px solid #1b5e20;
        }
    </style>
</head>
<body>
    <h1>Pengujian SQL Injection vs PDO Prepared Statement</h1>
    <p><strong>Penyusun:</strong> Nia Monika Putri (24.24.029898)</p>

    <form method="GET" action="">
        <label for="nis">Payload / NIS Uji:</label>
        <input type="text" id="nis" name="nis" value="<?= htmlspecialchars($inputNis, ENT_QUOTES, 'UTF-8') ?>" size="30">
        <button type="submit">Uji Query</button>
    </form>
    <p><small>Contoh payload serangan: <code>' OR '1'='1</code></small></p>

    <?php if ($error !== ''): ?>
        <p style="color: #c62828;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div class="box rentan">
        <h2>1. Versi Rentan (String Concatenation)</h2>
        <p>Query yang dieksekusi:</p>
        <pre><?= htmlspecialchars($sqlRentan, ENT_QUOTES, 'UTF-8') ?></pre>
        <p>Jumlah baris terambil: <strong><?= count($hasilRentan) ?></strong></p>
        <pre><?= htmlspecialchars(print_r($hasilRentan, true), ENT_QUOTES, 'UTF-8') ?></pre>
    </div>

    <div class="box aman">
        <h2>2. Versi Aman (PDO Prepared Statement di SiswaRepository)</h2>
        <p>Query menggunakan placeholder <code>:nis</code> sehingga input diperlakukan murni sebagai data.</p>
        <pre><?= htmlspecialchars(print_r($hasilAman, true), ENT_QUOTES, 'UTF-8') ?></pre>
    </div>

    <p style="margin-top: 20px;">
        <a href="index.php">Kembali ke Halaman Utama</a>
    </p>
</body>
</html>
