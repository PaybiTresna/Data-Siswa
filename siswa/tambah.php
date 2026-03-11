<?php 
require '../php/config.php';

$register = new TambahSiswa(); // Menginisialisasi objek TambahSiswa

if (isset($_POST["submit"])) {
    // Memanggil metode addSiswa dengan data yang dikirim melalui POST
    $result = $register->addSiswa(
        $_POST["nis"], 
        $_POST["nama"], 
        $_POST["tanggal_lahir"], 
        $_POST["alamat"], 
        $_POST["id_kelas"]);

    // Menangani hasil dari proses addSiswa
    if ($result == 1) {
        echo "<script>alert('Input data Sukses');</script>"; // Menampilkan alert sukses
        header("Refresh: 1; url=tampil.php"); // Redirect setelah 1 detik
        exit();
    } elseif ($result == 100) {
        echo "<script>alert('Terjadi Kesalahan, Silahkan Coba Lagi');</script>";
    }
}

include('../template/header2.php'); 
?>

<div class="container-fluid d-flex justify-content-center align-items-center">

                    <div class="card shadow mb-5 w-100 pb-5">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data Buku</h6>
                        </div>
                    <!-- Page Heading -->
                    <div class="w-100">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-5">Create an Account!</h1>
                            </div>
                            <form method="post" class="user">
                            <div class="form-group">
                                    <input type="hidden" name="id" class="form-control" id="exampleInputEmail"
                                        placeholder="Nama">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nis</label>
                                    <input type="text" name="nis" class="form-control" id="exampleInputEmail"
                                        placeholder="Nis">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nama</label>
                                    <input type="text" name="nama" class="form-control" id="exampleInputEmail"
                                        placeholder="Nama">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control" id="exampleInputEmail"
                                        placeholder="Tanggal Lahir">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" id="exampleInputEmail"
                                        placeholder="Alamat">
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
                                    Tambah Data
                                </button> 
                            </form>
                        </div>
                    </div>
                <!-- /.container-fluid -->

            </div>
        </div>

                <?php include('../template/footer2.php'); ?>