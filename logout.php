<?php
session_start();
session_unset();    // Hapus semua variabel session
session_destroy();  // Hapus session

header("Location: ./"); // Arahkan ke halaman login
exit();