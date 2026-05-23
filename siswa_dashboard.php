<?php
require_once 'koneksi.php';
if ($_SESSION['role'] != 'siswa') header("Location: index.php");

$app = new Tabungan();
$app->setUserLogin($_SESSION['nama']);
$riwayat = $app->getRiwayatSiswa($_SESSION['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div>Selamat datang, <b><?php echo $app->getUserLogin(); ?></b> (Kelas <?php echo $_SESSION['kelas']; ?>)</div>
        <div class="nav-links">
            <a href="siswa_masuk.php">Saldo Masuk</a>
            <a href="siswa_keluar.php">Saldo Keluar</a>
            <a href="logout.php" style="background-color: #dc3545;">Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            <h2>Riwayat Tabungan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Total Tabungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if ($riwayat->num_rows > 0) {
                        while ($row = $riwayat->fetch_assoc()) {
                            if ($row['jenis'] == 'masuk') {
                                $pemasukan = $row['nominal'];
                                $pengeluaran = 0;
                                $total += $pemasukan;
                            } else {
                                $pemasukan = 0;
                                $pengeluaran = $row['nominal'];
                                $total -= $pengeluaran;
                            }
                            echo "<tr>
                                    <td>{$row['tanggal']}</td>
                                    <td>Rp " . number_format($pemasukan) . "</td>
                                    <td>Rp " . number_format($pengeluaran) . "</td>
                                    <td>Rp " . number_format($total) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Belum ada riwayat tabungan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>