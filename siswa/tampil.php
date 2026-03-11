<?php
require_once '../php/config.php';
include('../template/header2.php'); 

$siswa = new Siswa();
if(isset($_GET['cari'])){
    $keyword = isset($_GET['cari']) ? $_GET['cari'] : '';
    $result = $siswa->searchSiswa($keyword);
} else {
    $result = $siswa->tampilSiswa();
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
            <h6 class="m-0 font-weight-bold text-dark">Data Siswa</h6>
        </div>
        <div class="w-100">
            <div class="p-5">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-5">Data Siswa</h1>
                </div>
                <div class="table-responsive">
                    <table class="table text-center" width="100%">
                        <thead class="thead-dark">
                        <tr>
        <th>No</th>
        <th>Nis</th>
        <th>Nama</th>
        <th>Tanggal Lahir</th>
        <th>Alamat</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>
    <?php 
    $no=1;
    while ($row = $result->fetch_array()){ 
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nis']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['tanggal_lahir']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['nama_kelas']; ?></td>
            <td>
            <a style="color:blue;" href="edit.php?nis=<?php echo $row['nis']; ?>">Edit |</a>
            <a style="color:red;" href="delete.php?nis=<?php echo $row['nis']; ?>"onclick="return confirm('Yakin Hapus?')">Hapus</a> 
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