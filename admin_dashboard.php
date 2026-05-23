<?php
require_once 'koneksi.php';
if ($_SESSION['role'] != 'admin') header("Location: index.php");

$app = new Tabungan();
$riwayat = $app->getSemuaRiwayat();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div>Dashboard <b>Admin</b></div>
        <div class="nav-links">
            <a href="admin_kelas.php?kelas=10">Kelas 10</a>
            <a href="admin_kelas.php?kelas=11">Kelas 11</a>
            <a href="admin_kelas.php?kelas=12">Kelas 12</a>
            <a href="admin_rekap.php">Rekapitulasi</a>
            <a href="logout.php" style="background-color: #dc3545;">Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            <h2>Semua Riwayat Tabungan Siswa</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Saldo Masuk</th>
                        <th>Saldo Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($riwayat->num_rows > 0) {
                        while ($row = $riwayat->fetch_assoc()) {
                            $masuk  = ($row['jenis'] == 'masuk') ? $row['nominal'] : 0;
                            $keluar = ($row['jenis'] == 'keluar') ? $row['nominal'] : 0;
                            echo "<tr>
                                    <td>{$row['tanggal']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['kelas']}</td>
                                    <td>Rp " . number_format($masuk) . "</td>
                                    <td>Rp " . number_format($keluar) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Belum ada transaksi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>