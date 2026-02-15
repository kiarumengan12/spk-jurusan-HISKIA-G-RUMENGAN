<?php
include 'conf/conf.php';

// Header agar file diekspor sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Hasil_SAW.xls");

// Judul kolom
echo "No\tNama Siswa\tJurusan\tNilai Preferensi (Skor)\tPeringkat\tTanggal Dibuat\n";

// Query hasil SAW
$query = "SELECT * FROM hasil_saw ORDER BY peringkat ASC";
$result = $conn->query($query);

$no = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo $no++ . "\t" .
            $row['nama_siswa'] . "\t" .
            $row['jurusan'] . "\t" .
            number_format($row['nilai_preferensi'], 4) . "\t" .
            $row['peringkat'] . "\t" .
            $row['created_at'] . "\n";
    }
} else {
    echo "Tidak ada data hasil perhitungan SAW.\n";
}
