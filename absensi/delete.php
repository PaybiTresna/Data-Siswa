<?php
require_once('../php/config.php');
$obj = new Absensi;
if(!$obj->detailDataAbsensi($_GET['id_absensi']))die("Eror: id not found");
$result = $obj->deleteAbsensi($_GET['id_absensi']);
if($result==1){
echo "<script>alert('Data berhasil dihapus');</script>";
header("location:tampil.php");
}
?>