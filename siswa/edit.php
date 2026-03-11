<?php
require_once('../php/config.php');
$obj = new Siswa();

if (isset($_POST["submit"])) {
    // Ambil data dari form
    $nis = $_GET['nis']; // Ambil nis dari URL
    $nama = $_POST["nama"];
    $tanggal_lahir = $_POST["tanggal_lahir"];
    $alamat = $_POST["alamat"];
    $id_kelas = $_POST["id_kelas"];

    // Panggil fungsi updateSiswa dengan 5 parameter
    $result = $obj->updateSiswa($nis, $nama, $tanggal_lahir, $alamat, $id_kelas);

    if ($result == 1) {
        echo "<script>alert('Data berhasil diperbaharui');</script>";
        header("Refresh: 1; url=tampil.php");  // Redirect setelah berhasil
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}

if (!isset($_GET['nis'])) {
    die("Error: Nis tidak ditemukan.");
}

$nis = $_GET['nis'];
$dataSiswa = $obj->detailDataSiswa($nis);

// Sertakan template header
include('../template/header2.php'); 
?>

<div class="container-fluid d-flex justify-content-center align-items-center">

                    <div class="card shadow mb-5 w-100 pb-5">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Data Buku</h6>
                        </div>
                    <!-- Page Heading -->
                    <div class="w-100">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-5">Masukkan Data Siswa</h1>
                            </div>
                            <form method="post" class="user">
                            <div class="form-group">
                                    <input type="hidden" name="id" class="form-control" id="exampleInputEmail"
                                        placeholder="Nama" value="<?php echo $obj->id;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nis</label>
                                    <input type="text" name="nis" class="form-control" id="exampleInputEmail"
                                        placeholder="Nis"value="<?php echo $obj->nis;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nama</label>
                                    <input type="text" name="nama" class="form-control" id="exampleInputEmail"
                                        placeholder="Nama"value="<?php echo $obj->nama;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control" id="exampleInputEmail"
                                        placeholder="Tanggal Lahir" value="<?php echo $obj->tanggal_lahir;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" id="exampleInputEmail"
                                        placeholder="Alamat" value="<?php echo $obj->alamat;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Kelas</label>
                                <select class="form-control" name="id_kelas">
                                <?php
                                $crudKelas = new CrudKelas();
                                $result = $crudKelas->tampilKelas();
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='" . $row['id_kelas'] . "'>" . $row['nama_kelas'] . "</option>";
                                }
                                ?>
                            </select>
                                </div>
                                <button name="submit" type="submit" value="submit" class="w-25 btn btn-dark btn-user btn-block">
                                    Konfirmasi
                                </button> 
                            </form>
                        </div>
                    </div>
                <!-- /.container-fluid -->

            </div>
        </div>

                <?php include('../template/footer2.php'); ?>