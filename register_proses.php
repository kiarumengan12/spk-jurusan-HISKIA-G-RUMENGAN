<?php
include 'conf/conf.php';

// Ambil data dari form
$username = trim($_POST['username']);
$name = trim($_POST['name']);
$password = $_POST['password'];
$role = $_POST['role']; // ambil role dari form (admin/siswa)

// Validasi input kosong
if (empty($username) || empty($name) || empty($password) || empty($role)) {
    echo "<script>
        alert('Semua kolom wajib diisi.');
        window.history.back();
    </script>";
    exit;
}

// Cek apakah username sudah digunakan
$checkSql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($checkSql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>
        alert('Username sudah digunakan, silakan pilih yang lain.');
        window.history.back();
    </script>";
    exit;
}

// Hash password
$hashed_pass = password_hash($password, PASSWORD_BCRYPT);

// Simpan ke database
$insertSql = "INSERT INTO users (username, name, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($insertSql);
$stmt->bind_param("ssss", $username, $name, $hashed_pass, $role);

if ($stmt->execute()) {
    echo "<script>
        alert('Registrasi berhasil! Silakan login.');
        window.location.href = 'login.php';
    </script>";
} else {
    echo "<script>
        alert('Registrasi gagal: " . $conn->error . "');
        window.history.back();
    </script>";
}

$stmt->close();
$conn->close();