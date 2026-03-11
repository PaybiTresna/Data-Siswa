<?php
require '../php/config.php';
require_once('../php/tcpdf/tcpdf.php');
$obj=new Nilai();

// buat objek TCPDF baru
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// atur judul laporan
$pdf->SetTitle('Laporan Siswa');

// atur margin halaman
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

// tambahkan halaman baru
$pdf->AddPage();

// tampilkan data buku dalam format tabel
$html = '<table border="1">';
$html .= '<tr><th>Id Nilai</th><th>Nama</th><th>Mata Pelajaran</th><th>Nilai</th></tr>';
$no = 1;
$data = $obj->tampilNilai();
while ($row = $data->fetch_array()) {
    $html .= '<tr>';
    $html .= '<td>' . $row['id_nilai'] . '</td>';
    $html .= '<td>' . $row['nama'] . '</td>';
    $html .= '<td>' . $row['nama_mapel'] . '</td>';
    $html .= '<td>' . $row['nilai'] . '</td>';
    $html .= '</tr>';
}
$html .= '</table>';

// tampilkan data tabel di dalam file PDF
$pdf->writeHTML($html, true, false, true, false, '');

// simpan file PDF di server
$pdf->Output('laporan_siswa.pdf', 'D');

?>
