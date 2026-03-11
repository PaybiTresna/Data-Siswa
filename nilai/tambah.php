<?php
require '../php/config.php';

$register = new TambahNilai();

if (isset($_POST["submit"])) {
    // Ambil data dari form
    $id_nilai = $_POST["id_nilai"] ?? null;
    $nis = $_POST["nis"] ?? null;
    $id_mapel = $_POST["id_mapel"] ?? null;
    $nilai = $_POST["nilai"] ?? null;

    // Panggil fungsi untuk menambahkan nilai
    $result = $register->addNilai($id_nilai, $nis, $id_mapel, $nilai);

    // Tampilkan hasil
    if ($result == 1) {
        echo "<script>alert('Input data Sukses'); window.location.href='tampil.php';</script>";
        exit();
    } elseif ($result == 10) {
        echo "<script>alert('ID nilai sudah digunakan');</script>";
    } elseif ($result == 100) {
        echo "<script>alert('Terjadi Kesalahan, Silahkan Coba Lagi');</script>";
    }
}

include('../template/header2.php');
?>

<div class="container-fluid d-flex justify-content-center align-items-center">

                    <div class="card shadow mb-5 w-100 pb-5">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data Nilai</h6>
                        </div>
                    <!-- Page Heading -->
                    <div class="w-100">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-5">Masukan Data Nilai</h1>
                            </div>
                            <form method="post" class="user">
                            <div class="form-group">
                                    <input type="hidden" name="id_nilai" class="form-control" id="exampleInputEmail"
                                        placeholder="Nama">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nis</label>
                                    <input type="text" name="nis" class="form-control" id="exampleInputEmail"
                                        placeholder="Nis">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Mata Pelajaran</label>
                                <select class="form-control" name="id_mapel">
                                <?php
                                $mapel = new Mapel();
                                $result = $mapel->tampilMapel();
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='" . $row['id_mapel'] . "'>" . $row['nama_mapel'] . "</option>";
                                }
                                ?>
                            </select>
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nilai</label>
                                    <input type="text" name="nilai" class="form-control" id="exampleInputEmail"
                                        placeholder="Nilai">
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