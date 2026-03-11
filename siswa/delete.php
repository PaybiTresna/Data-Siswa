<?php
require_once('../php/config.php');
$obj = new Siswa;
if(!$obj->detailDataSiswa($_GET['nis']))die("Eror: id not found");
$result = $obj->deleteSiswa($_GET['nis']);
if($result==1){
echo "<script>alert('Data berhasil dihapus');</script>";
header("location:tampil.php");
}
?>