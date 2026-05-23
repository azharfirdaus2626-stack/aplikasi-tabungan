<?php
session_start();

// Kelas Induk (Parent Class) untuk koneksi Database
class Database {
    protected $conn;

    public function __construct() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "tabungan_db";

        $this->conn = new mysqli($host, $user, $pass, $db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}

// Kelas Anak (Child Class) menerapkan Inheritance dan Encapsulation
class Tabungan extends Database {
    private $user_login; // Penerapan Encapsulation (private property)

    public function __construct() {
        parent::__construct(); // Memanggil constructor parent
    }

    // Setter untuk Encapsulation
    public function setUserLogin($user) {
        $this->user_login = $user;
    }

    // Getter untuk Encapsulation
    public function getUserLogin() {
        return $this->user_login;
    }

    // Method Login Admin dan Siswa
    public function login($username, $password) {
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = $this->conn->query($query);
        
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $_SESSION['id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['kelas'] = $data['kelas'];
            return $data['role'];
        }
        return false;
    }

    // Method Tambah Saldo (Masuk / Keluar)
    public function tambahTransaksi($user_id, $tanggal, $jenis, $nominal, $kelas) {
        $query = "INSERT INTO tabungan (user_id, tanggal, jenis, nominal, kelas) 
                  VALUES ('$user_id', '$tanggal', '$jenis', '$nominal', '$kelas')";
        return $this->conn->query($query);
    }

    // Method Riwayat Tabungan Khusus 1 Siswa
    public function getRiwayatSiswa($user_id) {
        $query = "SELECT * FROM tabungan WHERE user_id = '$user_id' ORDER BY tanggal ASC";
        return $this->conn->query($query);
    }

    // Method Riwayat Semua Siswa untuk Admin
    public function getSemuaRiwayat() {
        $query = "SELECT tabungan.*, users.nama FROM tabungan 
                  JOIN users ON tabungan.user_id = users.id 
                  ORDER BY tabungan.tanggal DESC";
        return $this->conn->query($query);
    }

    // Method Riwayat Berdasarkan Kelas
    public function getRiwayatByKelas($kelas) {
        $query = "SELECT tabungan.*, users.nama FROM tabungan 
                  JOIN users ON tabungan.user_id = users.id 
                  WHERE tabungan.kelas = '$kelas' 
                  ORDER BY tabungan.tanggal ASC";
        return $this->conn->query($query);
    }

    // Method Rekapitulasi per Hari
    public function getRekapitulasi() {
        $query = "SELECT tanggal,
                  SUM(CASE WHEN kelas = '10' AND jenis = 'masuk' THEN nominal ELSE 0 END) - 
                  SUM(CASE WHEN kelas = '10' AND jenis = 'keluar' THEN nominal ELSE 0 END) AS total_10,
                  SUM(CASE WHEN kelas = '11' AND jenis = 'masuk' THEN nominal ELSE 0 END) - 
                  SUM(CASE WHEN kelas = '11' AND jenis = 'keluar' THEN nominal ELSE 0 END) AS total_11,
                  SUM(CASE WHEN kelas = '12' AND jenis = 'masuk' THEN nominal ELSE 0 END) - 
                  SUM(CASE WHEN kelas = '12' AND jenis = 'keluar' THEN nominal ELSE 0 END) AS total_12
                  FROM tabungan GROUP BY tanggal ORDER BY tanggal DESC";
        return $this->conn->query($query);
    }
}
?>