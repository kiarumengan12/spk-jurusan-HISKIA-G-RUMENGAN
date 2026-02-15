<?php
require_once __DIR__ . '/vendor/autoload.php';
include 'conf/conf.php';

$mpdf = new \Mpdf\Mpdf();

// Judul laporan
$html = '
<h2 style="text-align:center;">Laporan Hasil Perhitungan SAW</h2>
<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background-color:#f2f2f2;">
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Jurusan</th>
            <th>Nilai Preferensi (Skor)</th>
            <th>Peringkat</th>
            <th>Tanggal Dibuat</th>
        </tr>
    </thead>
    <tbody>';

// Query hasil SAW
$query = "SELECT * FROM hasil_saw ORDER BY peringkat ASC";
$result = $conn->query($query);

$no = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '
        <tr>
            <td style="text-align:center;">' . $no++ . '</td>
            <td>' . htmlspecialchars($row['nama_siswa']) . '</td>
            <td>' . htmlspecialchars($row['jurusan']) . '</td>
            <td style="text-align:center;">' . number_format($row['nilai_preferensi'], 4) . '</td>
            <td style="text-align:center; font-weight:bold;">' . $row['peringkat'] . '</td>
            <td style="text-align:center;">' . $row['created_at'] . '</td>
        </tr>';
    }
} else {
    $html .= '
        <tr>
            <td colspan="6" style="text-align:center;">Belum ada data hasil perhitungan SAW.</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

// Tambahkan footer tanggal cetak
$html .= '<br><p style="text-align:right;">Dicetak pada: ' . date("d-m-Y H:i:s") . '</p>';

// Tulis ke PDF
$mpdf->WriteHTML($html);
$mpdf->Output('Laporan_Hasil_SAW.pdf', 'D');
