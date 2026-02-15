<?php
session_start();
include 'conf/conf.php';

// Ambil data dari form
$input = $_POST['username']; // Bisa username atau name
$password = $_POST['password'];

// Cek di database (username atau name)
$sql = "SELECT * FROM users WHERE username = ? OR name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $input, $input);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Simpan data sesi
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Arahkan berdasarkan role
        if ($user['role'] === 'admin') {
            echo "<script>
                alert('Login berhasil sebagai Admin!');
                window.location.href = 'index.php';
            </script>";
        } else {
            echo "<script>
                alert('Login berhasil sebagai Siswa!');
                window.location.href = 'index.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Password salah!');
            window.history.back();
        </script>";
    }
} else {
    echo "<script>
        alert('Username atau nama tidak ditemukan!');
        window.history.back();
    </script>";
}

$stmt->close();
$conn->close();