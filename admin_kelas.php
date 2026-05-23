<?php
require_once 'koneksi.php';
if ($_SESSION['role'] != 'admin') header("Location: index.php");

$app = new Tabungan();
$kelas = $_GET['kelas'];
$riwayat = $app->getRiwayatByKelas($kelas);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas <?php echo $kelas; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div>Riwayat Tabungan <b>Kelas <?php echo $kelas; ?></b></div>
        <div class="nav-links">
            <a href="admin_dashboard.php">Kembali ke Dashboard</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            <h2>Data Detail Transaksi Kelas <?php echo $kelas; ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Nabung</th>
                        <th>Nama Siswa</th>
                        <th>Nominal Menabung</th>
                        <th>Nominal Saldo Keluar</th>
                        <th>Total Saldo Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Menyimpan total per siswa menggunakan array
                    $saldo_siswa = []; 
                    
                    if ($riwayat->num_rows > 0) {
                        while ($row = $riwayat->fetch_assoc()) {
                            $nama = $row['nama'];
                            if (!isset($saldo_siswa[$nama])) {
                                $saldo_siswa[$nama] = 0;
                            }

                            if ($row['jenis'] == 'masuk') {
                                $masuk = $row['nominal'];
                                $keluar = 0;
                                $saldo_siswa[$nama] += $masuk;
                            } else {
                                $masuk = 0;
                                $keluar = $row['nominal'];
                                $saldo_siswa[$nama] -= $keluar;
                            }

                            echo "<tr>
                                    <td>{$row['tanggal']}</td>
                                    <td>{$nama}</td>
                                    <td>Rp " . number_format($masuk) . "</td>
                                    <td>Rp " . number_format($keluar) . "</td>
                                    <td>Rp " . number_format($saldo_siswa[$nama]) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Data kelas kosong.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>