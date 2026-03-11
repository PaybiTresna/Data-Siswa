<?php
require_once('../php/config.php');
$obj = new Nilai();

if (!isset($_GET['id_nilai'])) {
    die("Error: Id tidak ditemukan.");
}

$id_nilai = $_GET['id_nilai'];
$dataNilai = $obj->detailDataNilai($id_nilai);

if (!$dataNilai) {
    die("Error: Data tidak ditemukan.");
}

if (isset($_POST["submit"])) {
    // Ambil data dari form
    $nis = $_POST["nis"];
    $id_mapel = $_POST["id_mapel"];
    $nilai = $_POST["nilai"];

    // Validasi data
    if (empty($nis) || empty($id_mapel) || !is_numeric($nilai)) {
        echo "<script>alert('Data tidak valid');</script>";
    } else {
        // Panggil fungsi updateNilai
        $result = $obj->updateNilai($id_nilai, $nis, $id_mapel, $nilai);

        if ($result == 1) {
            echo "<script>alert('Data berhasil diperbaharui'); window.location.href='tampil.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal memperbarui data');</script>";
        }
    }
}

// Sertakan template header
include('../template/header2.php');
?>
<div class="container-fluid d-flex justify-content-center align-items-center">

<div class="card shadow mb-5 w-100 pb-5">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Data Nilai</h6>
                        </div>
                    <!-- Page Heading -->
                    <div class="w-100">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-5"> Data Nilai</h1>
                            </div>
                            <form method="post" class="user">
                            <div class="form-group">
                                    <input type="hidden" name="id_nilai" class="form-control" id="exampleInputEmail"
                                        placeholder="Id">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nis</label>
                                    <input type="text" name="nis" class="form-control" id="exampleInputEmail"
                                        placeholder="Nis" value="<?php echo $obj->nis;?>">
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
                                        placeholder="Nilai" value="<?php echo $obj->nilai;?>">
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