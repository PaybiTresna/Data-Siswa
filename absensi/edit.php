<?php
require_once('../php/config.php');
$obj = new Absensi();

if (!isset($_GET['id_absensi'])) {
    die("Error: Id tidak ditemukan.");
}

$id_absensi = $_GET['id_absensi'];
$dataAbsesnsi = $obj->detailDataAbsensi($id_absensi);

if (!$dataAbsesnsi) {
    die("Error: Data tidak ditemukan.");
}

if (isset($_POST["submit"])) {
    // Ambil data dari form
    $nis = $_POST["nis"];
    $date = $_POST["tanggal"];
    $status = $_POST["status"];

    $valid_status = ['hadir', 'tidak hadir', 'izin', 'sakit'];
    if (empty($nis) || empty($date) || !in_array($status, $valid_status)) {
        echo "<script>alert('Data tidak valid');</script>";
    } else {
        // Panggil fungsi updateAbsensi
        $result = $obj->updateAbsensi($id_absensi, $nis, $date, $status);

        if ($result == 1) {
            echo "<script>alert('Data berhasil diperbarui'); window.location.href='tampil.php';</script>";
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
                                    <input type="hidden" name="id_absensi" class="form-control" id="exampleInputEmail"
                                        placeholder="Id">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Nis</label>
                                    <input type="text" name="nis" class="form-control" id="exampleInputEmail"
                                        placeholder="Nis" value="<?php echo $obj->nis;?>">
                                </div>
                                <div class="form-group">
                                <label for="exampleFormControlFile1">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" id="exampleInputEmail"
                                        placeholder="Tanggal" value="<?php echo $obj->tanggal;?>">
                                </div>
                                <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" name="status" id="status">
                                <option value="hadir">Hadir</option>
                                <option value="tidak hadir">Tidak hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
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