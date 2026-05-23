<?php
require_once 'koneksi.php';
$app = new Tabungan();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $role = $app->login($username, $password);
 
    if ($role == 'admin') {
        header("Location: admin_dashboard.php");
        exit;
    } elseif ($role == 'siswa') {
        header("Location: siswa_dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Buku Tabungan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Halaman Login</h2>
            <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>