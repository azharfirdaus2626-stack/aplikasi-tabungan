<?php
require_once 'koneksi.php';
if ($_SESSION['role'] != 'siswa') header("Location: index.php");

$app = new Tabungan();

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $nominal = $_POST['nominal'];
    $kelas = $_POST['kelas'];

    if ($app->tambahTransaksi($_SESSION['id'], $tanggal, 'keluar', $nominal, $kelas)) {
        header("Location: siswa_dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Saldo Keluar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <div class="card" style="width: 400px;">
            <h2>Tarik Saldo Keluar</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label>Nominal Ditarik (Rp)</label>
                    <input type="number" name="nominal" required>
                </div>
                <div class="form-group">
                    <label>Kelas Siswa</label>
                    <input type="text" name="kelas" value="<?php echo $_SESSION['kelas']; ?>" readonly required>
                </div>
                <button type="submit" name="simpan" class="btn" style="width: 100%;">Selesai</button>
            </form>
            <br>
            <a href="siswa_dashboard.php" style="text-align: center; display: block;">Kembali</a>
        </div>
    </div>
</body>
</html>