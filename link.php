<?php
@$page = $_GET['q'];
if (!empty($page)) {
    switch ($page) {

        // beranda
        case 'beranda':
            include './pages/beranda/beranda.php';
            break;

        case 'daftar_siswa':
            include './pages/daftar_siswa/daftar_siswa.php';
            break;

        case 'add_daftar_siswa':
            include './pages/daftar_siswa/add_daftar_siswa/add_daftar_siswa.php';
            break;

        case 'edit_daftar_siswa':
            include './pages/daftar_siswa/edit_daftar_siswa/edit_daftar_siswa.php';
            break;

        case 'delete_daftar_siswa':
            include './pages/daftar_siswa/delete_daftar_siswa/delete_daftar_siswa.php';
            break;


        case 'daftar_jurusan':
            include './pages/daftar_jurusan/daftar_jurusan.php';
            break;

        case 'add_daftar_jurusan':
            include './pages/daftar_jurusan/add_daftar_jurusan/add_daftar_jurusan.php';
            break;

        case 'edit_daftar_jurusan':
            include './pages/daftar_jurusan/edit_daftar_jurusan/edit_daftar_jurusan.php';
            break;

        case 'delete_daftar_jurusan':
            include './pages/daftar_jurusan/delete_daftar_jurusan/delete_daftar_jurusan.php';
            break;


        case 'daftar_kriteria':
            include './pages/daftar_kriteria/daftar_kriteria.php';
            break;

        case 'add_daftar_kriteria':
            include './pages/daftar_kriteria/add_daftar_kriteria/add_daftar_kriteria.php';
            break;

        case 'edit_daftar_kriteria':
            include './pages/daftar_kriteria/edit_daftar_kriteria/edit_daftar_kriteria.php';
            break;

        case 'delete_daftar_kriteria':
            include './pages/daftar_kriteria/delete_daftar_kriteria/delete_daftar_kriteria.php';
            break;


        case 'sub_kriteria':
            include './pages/sub_kriteria/sub_kriteria.php';
            break;

        case 'add_sub_kriteria':
            include './pages/sub_kriteria/add_sub_kriteria/add_sub_kriteria.php';
            break;

        case 'edit_sub_kriteria':
            include './pages/sub_kriteria/edit_sub_kriteria/edit_sub_kriteria.php';
            break;

        case 'delete_sub_kriteria':
            include './pages/sub_kriteria/delete_sub_kriteria/delete_sub_kriteria.php';
            break;


        case 'hasil_rekomendasi':
            include './pages/hasil_rekomendasi/hasil_rekomendasi.php';
            break;

        case 'laporan':
            include './pages/laporan/laporan.php';
            break;

        case 'pengaturan':
            include './pages/pengaturan/pengaturan.php';
            break;

        case 'update_pengaturan':
            include './pages/pengaturan/update_pengaturan/update_pengaturan.php';
            break;



        case 'nilai_siswa':
            include './pages/nilai_siswa/nilai_siswa.php';
            break;

        case 'add_nilai_siswa':
            include './pages/nilai_siswa/add_nilai_siswa/add_nilai_siswa.php';
            break;

        case 'edit_nilai_siswa':
            include './pages/nilai_siswa/edit_nilai_siswa/edit_nilai_siswa.php';
            break;

        case 'delete_nilai_siswa':
            include './pages/nilai_siswa/delete_nilai_siswa/delete_nilai_siswa.php';
            break;

        case 'hasil_saya':
            include './pages/hasil_saya/hasil_saya.php';
            break;
    }
} else {
    include './pages/beranda/beranda.php';
}