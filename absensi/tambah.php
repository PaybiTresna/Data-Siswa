<?php 
require '../php/config.php';

$register = new TambahAbsensi(); // Menginisialisasi objek TambahAbsensi

if (isset($_POST["submit"])) {
    // Memanggil metode addAbsensi dengan data yang dikirim melalui POST
    $result = $register->addAbsensi(
        $_POST["id_absensi"], 
        $_POST["nis"], 
        $_POST["tanggal"], 
        $_POST["status"]);

    // Menangani hasil dari proses addAbsensi
    if ($result == 1) {
        echo "<script>alert('Input data Sukses');</script>"; // Menampilkan alert sukses
        header("Refresh: 1; url=tampil.php"); // Redirect setelah 1 detik
        exit();
    } else {
        echo "<script>alert('Terjadi kesalahan. Periksa kembali data yang dimasukkan.');</script>";
    }
}

include('../template/header2.php');
?>

<div class="container-fluid d-flex justify-content-center align-items-center">
    <div class="card shadow mb-5 w-100 pb-5">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tambah Absensi</h6>
        </div>
        <div class="w-100">
            <div class="p-5">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-5">Masukkan Data</h1>
                </div>
                <form method="post" class="user">
                  
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" placeholder="Pilih Tanggal" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="hadir">Hadir</option>
                            <option value="tidak hadir">Tidak Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>

                    <button name="submit" type="submit" class="w-25 btn btn-dark btn-user btn-block">
                        Konfirmasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../template/footer2.php'); ?>
