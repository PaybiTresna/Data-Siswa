<?php
require_once '../php/config.php';
include('../template/header2.php'); 

$nilai = new Nilai();
if(isset($_GET['cari'])){
    $keyword = isset($_GET['cari']) ? $_GET['cari'] : '';
    $result = $nilai->searchNilai($keyword);
} else {
    $result = $nilai->tampilNilai();
}
?>
 
<div class="container-fluid d-flex justify-content-center align-items-center">
    <div class="card shadow mb-5 w-100 pb-5">
    <?php 
if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    echo "<b class='p-3'>Hasil pencarian : ".$cari."</b>";
}
?>

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-dark">Data Nilai</h6>
        </div>
        <div class="w-100">
            <div class="p-5">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-5">Data Nilai</h1>
                </div>
                
                <div class="table-responsive">
                    <table class="table text-center" width="100%">
                        <thead class="thead-dark">
                        <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Mata Pelajaran</th>
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>
    <?php 
    $no=1;
    while ($row = $result->fetch_array()){ 
    ?>
        <tr>
            <td><?php echo $row['id_nilai']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['nama_mapel']; ?></td>
            <td><?php echo $row['nilai']; ?></td>
            <td>
            <a style="color:blue;" href="edit.php?id_nilai=<?php echo $row['id_nilai']; ?>">Edit |</a>
            <a style="color:red;" href="delete.php?id_nilai=<?php echo $row['id_nilai']; ?>"onclick="return confirm('Yakin Hapus?')">Hapus</a> 
            </td>
        </tr> 
    <?php
    } 
    ?>
                    </table>
</div>
            <a class="btn btn-dark" href="tambah.php">Tambah Data</a>
            </div>
        </div>
    </div>
</div>

<?php include('../template/footer2.php'); ?>