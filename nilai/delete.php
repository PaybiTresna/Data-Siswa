<?php
require_once('../php/config.php');
$obj = new Nilai;
if(!$obj->detailDataNilai($_GET['id_nilai']))die("Eror: id not found");
$result = $obj->deleteNilai($_GET['id_nilai']);
if($result==1){
echo "<script>alert('Data berhasil dihapus');</script>";
header("location:tampil.php");
}
?>