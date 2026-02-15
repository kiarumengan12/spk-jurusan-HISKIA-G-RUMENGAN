<?php
session_start();
include 'conf/conf.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kia Admin</title>
    <link rel="stylesheet" href="vendors/feather/feather.css">
    <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
    <link rel="stylesheet" href="css/vertical-layout-light/style1.css">
    <link rel="shortcut icon" href="images/favicon.png" />

    <link rel="stylesheet" href="fontawesome/css/all.css">
    <link rel="stylesheet" href="css/baru1.css">
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images/logobsr3.png" class="mr-2"
                        alt="logo" width="180px" style="height: 50px; margin-left: 20px;" /></a>
                <a class="navbar-brand brand-logo-mini" href="index.php"><img src="images/logokcl3.png"
                        alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="icon-menu"></span>
                </button>
                <ul class="navbar-nav mr-lg-2">
                    <li class="nav-item">
                        <span id="currentDateTime" class="nav-link"></span>
                    </li>
                </ul>

                <script>
                function updateDateTime() {
                    const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
                    const now = new Date();

                    // Get the current day
                    const day = days[now.getDay()];

                    // Get the current time (HH:MM:SS)
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const seconds = String(now.getSeconds()).padStart(2, '0');

                    // Display in format: Senin, 10:30:45
                    const formattedDateTime = `${day}, ${hours}:${minutes}:${seconds}`;
                    document.getElementById('currentDateTime').textContent = formattedDateTime;
                }

                // Update the date and time every second
                setInterval(updateDateTime, 1000);
                updateDateTime(); // Initial call to display time immediately
                </script>


                <ul class="navbar-nav navbar-nav-right">

                    <li class="nav-item nav-profile dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                            <img src="images/user.png" alt="profile" />
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown"
                            aria-labelledby="profileDropdown">
                            <a class="dropdown-item">
                                <i class="ti-settings text-primary"></i>
                                Settings
                            </a>
                            <a href="logout.php" class="dropdown-item">
                                <i class="ti-power-off text-primary"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                    data-toggle="offcanvas">
                    <span class="icon-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <div class="theme-setting-wrapper">
                <div id="settings-trigger"><i class="ti-settings"></i></div>
                <div id="theme-settings" class="settings-panel">
                    <i class="settings-close ti-close"></i>
                    <p class="settings-heading">SIDEBAR SKINS</p>
                    <div class="sidebar-bg-options selected" id="sidebar-light-theme">
                        <div class="img-ss rounded-circle bg-light border mr-3"></div>Light
                    </div>
                    <div class="sidebar-bg-options" id="sidebar-dark-theme">
                        <div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark
                    </div>
                    <p class="settings-heading mt-2">HEADER SKINS</p>
                    <div class="color-tiles mx-0 px-4">
                        <div class="tiles success"></div>
                        <div class="tiles warning"></div>
                        <div class="tiles danger"></div>
                        <div class="tiles info"></div>
                        <div class="tiles dark"></div>
                        <div class="tiles default"></div>
                    </div>
                </div>
            </div>
            <div id="right-sidebar" class="settings-panel">
                <i class="settings-close ti-close"></i>
                <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab"
                            aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab"
                            aria-controls="chats-section">CHATS</a>
                    </li>
                </ul>
            </div>
            <?php
            $currentPage = isset($_GET['q']) ? $_GET['q'] : 'beranda';
            $role = $_SESSION['role']; // Ambil role dari session
            ?>

            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <li class="nav-item <?php echo $currentPage == 'beranda' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=beranda">
                            <i class="icon-grid menu-icon"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <?php if ($role == 'admin'): ?>
                    <!-- Menu untuk ADMIN -->
                    <li class="nav-item <?php echo $currentPage == 'daftar_siswa' ? 'active' : ''; ?>">
                        <a class="nav-link" data-toggle="collapse" href="#manage-students" aria-expanded="false">
                            <i class="icon-head menu-icon"></i>
                            <span class="menu-title">Manajemen Siswa</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?php echo $currentPage == 'daftar_siswa' ? 'show' : ''; ?>"
                            id="manage-students">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"><a
                                        class="nav-link <?php echo $currentPage == 'daftar_siswa' ? 'active' : ''; ?>"
                                        href="?q=daftar_siswa">Daftar Siswa</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item <?php echo $currentPage == 'daftar_jurusan' ? 'active' : ''; ?>">
                        <a class="nav-link" data-toggle="collapse" href="#manage-departments" aria-expanded="false">
                            <i class="icon-book menu-icon"></i>
                            <span class="menu-title">Manajemen Jurusan</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?php echo $currentPage == 'daftar_jurusan' ? 'show' : ''; ?>"
                            id="manage-departments">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"><a
                                        class="nav-link <?php echo $currentPage == 'daftar_jurusan' ? 'active' : ''; ?>"
                                        href="?q=daftar_jurusan">Daftar Jurusan</a></li>
                            </ul>
                        </div>
                    </li>

                    <li
                        class="nav-item <?php echo in_array($currentPage, ['daftar_kriteria', 'nilai_siswa']) ? 'active' : ''; ?>">
                        <a class="nav-link" data-toggle="collapse" href="#manage-criteria" aria-expanded="false">
                            <i class="fa-solid fa-list menu-icon"></i>
                            <span class="menu-title">Manajemen Kriteria</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?php echo in_array($currentPage, ['daftar_kriteria', 'nilai_siswa']) ? 'show' : ''; ?>"
                            id="manage-criteria">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"><a
                                        class="nav-link <?php echo $currentPage == 'daftar_kriteria' ? 'active' : ''; ?>"
                                        href="?q=daftar_kriteria">Daftar Kriteria</a></li>
                                <li class="nav-item"><a
                                        class="nav-link <?php echo $currentPage == 'nilai_siswa' ? 'active' : ''; ?>"
                                        href="?q=nilai_siswa">Daftar Nilai Siswa</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item <?php echo $currentPage == 'hasil_rekomendasi' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=hasil_rekomendasi">
                            <i class="icon-bar-graph menu-icon"></i>
                            <span class="menu-title">Hasil Rekomendasi</span>
                        </a>
                    </li>

                    <li class="nav-item <?php echo $currentPage == 'laporan' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=laporan">
                            <i class="icon-paper menu-icon"></i>
                            <span class="menu-title">Laporan</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($role == 'siswa'): ?>
                    <!-- Menu untuk SISWA -->
                    <!-- <li class="nav-item <?php echo $currentPage == 'profil' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=profil">
                            <i class="icon-head menu-icon"></i>
                            <span class="menu-title">Profil Saya</span>
                        </a>
                    </li> -->

                    <li class="nav-item <?php echo $currentPage == 'hasil_saya' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=hasil_saya">
                            <i class="icon-bar-graph menu-icon"></i>
                            <span class="menu-title">Hasil Rekomendasi</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item <?php echo $currentPage == 'pengaturan' ? 'active' : ''; ?>">
                        <a class="nav-link" href="?q=pengaturan">
                            <i class="fa-solid fa-gear menu-icon"></i>
                            <span class="menu-title">Pengaturan Akun</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket menu-icon"></i>
                            <span class="menu-title">Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>



            <div class="main-panel">
                <div class="content-wrapper">


                    <?php
                    include 'link.php';
                    ?>

                </div>
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2021.
                            <a href="#" target="_blank"></a> Hizkia. All rights reserved.</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hizkia & made
                            with <i class="ti-heart text-danger ml-1"></i></span>
                    </div>
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Distributed by <a
                                href="" target="_blank">Hizkia</a></span>
                    </div>
                </footer>
            </div>
        </div>
    </div>



    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="vendors/chart.js/Chart.min.js"></script>
    <script src="vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="js/dataTables.select.min.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/todolist.js"></script>

    <script src="js/dashboard.js"></script>
    <script src="js/Chart.roundedBarCharts.js"></script>

</body>

</html>