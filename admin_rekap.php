<?php
require_once 'koneksi.php';
if ($_SESSION['role'] != 'admin') header("Location: index.php");

$app = new Tabungan();
$rekap = $app->getRekapitulasi();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rekapitulasi Tabungan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div><b>Rekapitulasi Total Saldo</b></div>
        <div class="nav-links">
            <a href="admin_dashboard.php">Kembali ke Dashboard</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            <h2>Rekapitulasi Tabungan per Hari</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Saldo Kelas 10</th>
                        <th>Total Saldo Kelas 11</th>
                        <th>Total Saldo Kelas 12</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($rekap->num_rows > 0) {
                        while ($row = $rekap->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['tanggal']}</td>
                                    <td>Rp " . number_format($row['total_10']) . "</td>
                                    <td>Rp " . number_format($row['total_11']) . "</td>
                                    <td>Rp " . number_format($row['total_12']) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Belum ada rekapitulasi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>