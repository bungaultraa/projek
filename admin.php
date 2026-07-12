<?php
session_start();

// kalo belum login, tajong balik ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$file = "pesanan.txt";
$pesanan = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // nama|email|buku|jumlah_hari
        $data = explode("|", $line);
        if (count($data) === 4) {
            $pesanan[] = $data;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Daftar Pesanan Book Haven</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="header">
        <h1>📖 Daftar Pesanan - Book Haven</h1>
        <a class="logout" href="logout.php">Logout</a>
    </div>

    <?php if (empty($pesanan)): ?>
        <p class="empty">Belum ada pesanan masuk.</p>
    <?php else: ?>
 <table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Penyewa</th>
            <th>Email</th>
            <th>Buku</th>
            <th>Jumlah Hari</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pesanan as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row[0]) ?></td>
                <td><?= htmlspecialchars($row[1]) ?></td>
                <td><?= htmlspecialchars($row[2]) ?></td>
                <td><?= htmlspecialchars($row[3]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    <?php endif; ?>
</body>
</html>