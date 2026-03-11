
<?php
    session_start();
    
    class Connection {
        public $host = "localhost";
        public $user = "root";
        public $password = "";
        public $db_name = "data_siswa";
        public $conn;
    
        public function __construct() {
            $this->conn = mysqli_connect($this->host, $this->user, $this->password, $this->db_name);
            if (!$this->conn) {
                die("Failed to connect to database: " . mysqli_connect_error());
            }
        }
    }
    
    // class untuk register
    class Register extends Connection {
        public function registration($id, $username, $password, $cpass) {
            $duplicate = mysqli_query($this->conn, "SELECT * FROM pengguna WHERE id ='$id'");
            if (mysqli_num_rows($duplicate) > 0) {
                return 10; // ID sudah terdaftar
            } else {
                if ($password == $cpass) {
                    // Pastikan $level adalah integer atau nilai yang sesuai dengan jenis kolom
                    $query = "INSERT INTO pengguna (id, username, password) VALUES (?, ?, ?)";
                    $stmt = $this->conn->prepare($query);
                    $stmt->bind_param("iss", $id, $username, $password);
                    $stmt->execute();
                    $stmt->close();
                    return 1; // Registrasi berhasil
                } else {
                    return 100; // Password tidak cocok
                }
            }
        }
    }  

        //class untuk login
        class Login extends Connection {
            public $id;
        
            public function loginan($username, $password) {
                // Query untuk memeriksa username dan password
                $result = mysqli_query($this->conn, "SELECT * FROM pengguna WHERE username = '$username' AND password = '$password'");
                $row = mysqli_fetch_assoc($result);
        
                // Cek apakah ada hasil dari query
                if (mysqli_num_rows($result) > 0) {
                    $this->id = $row["username"];
                    return 1; // Login berhasil
                } else {
                    return 100; // Login gagal
                }
            }
        
            public function idUser() {
                return $this->id;
            }
        }
        //tambah nilai
        class TambahNilai extends Connection {
            public function addNilai($id_nilai, $nis, $id_mapel, $nilai) {
                // Validasi input data
                if (empty($nis) || empty($id_mapel) || !is_numeric($nilai)) {
                    return 100; // Parameter tidak valid
                }
        
                // Cek duplicate ID (hanya jika relevan)
                $duplicate = mysqli_query($this->conn, "SELECT * FROM nilai WHERE id_nilai = '$id_nilai'");
                if (mysqli_num_rows($duplicate) > 0) {
                    return 10; // ID nilai sudah digunakan
                }
        
                // Query untuk menambahkan nilai
                $query = "INSERT INTO nilai (id_nilai, nis, id_mapel, nilai) VALUES ('$id_nilai', '$nis', '$id_mapel', '$nilai')";
                if (mysqli_query($this->conn, $query)) {
                    return 1; // Nilai berhasil ditambahkan
                } else {
                    return 100; // Terjadi kesalahan
                }
            }
        }
        //tambah siswa

            class TambahSiswa extends Connection {
                public function addSiswa($nis, $nama, $tanggal_lahir, $alamat, $id_kelas) {
                    $duplicate = mysqli_query($this->conn, "SELECT * FROM siswa WHERE nis ='$nis'");
                    if(mysqli_num_rows($duplicate) > 0) {
                        return 10; // ID kategori sudah digunakan
                    } else {
                        if( $nis && $nama && $tanggal_lahir && $alamat && $id_kelas) {
                            $query = "INSERT INTO siswa (nis, nama, tanggal_lahir, alamat, id_kelas) VALUES ('$nis', '$nama', '$tanggal_lahir', '$alamat', '$id_kelas')";
                            mysqli_query($this->conn, $query);
                                return 1; // Buku berhasil ditambahkan
                        } else {
                            return 100; // Parameter tidak valid
                        }
                    }
                }
            }
            //tambah absensi
            class TambahAbsensi extends Connection {
                public function addAbsensi($id_absensi, $nis, $tanggal, $status) {
                    // Cek duplikasi ID absensi (jika ID wajib diisi)
                    if (!empty($id_absensi)) {
                        $stmt = $this->conn->prepare("SELECT * FROM absensi WHERE id_absensi = ?");
                        $stmt->bind_param("i", $id_absensi);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            return 10; // ID duplikat
                        }
                    }
            
                    // Insert data ke database
                    $stmt = $this->conn->prepare("INSERT INTO absensi (id_absensi, nis, tanggal, status) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("isss", $id_absensi, $nis, $tanggal, $status);
                    if ($stmt->execute()) {
                        return 1; // Sukses
                    } else {
                        return 100; // Gagal
                    }
                }
            }
            

            // class untuk Kelas
            class CrudKelas extends Connection{
                public function prepare($data){
                $perintah = $this->conn->prepare($data);
                if(!$perintah)die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                return $perintah;
                }
                public function query($data){
                $perintah = $this->conn->query($data);
                if(!$perintah)die("Terjadi kesalahan pada query statement".$this->conn->error);
                return $perintah;
                }
                public function insertKelas($id_kelas, $nama_kelas){
                $query ="INSERT INTO kelas (id_kelas, nama_kelas) values ('$id_kelas','$nama_kelas')";
                mysqli_query($this->conn, $query);
                return 1; 
                }
                public function tampilKelas(){
                $sql="SELECT * FROM kelas";
                $perintah=$this->query($sql);
                return $perintah;
                }
                
                public function detailDataKelas($data){
                $sql="SELECT id_kelas, nama_kelas FROM kelas WHERE id_kelas=?";
                if($stmt=$this->conn->prepare($sql)):
                $stmt->bind_param("i",$param_data);
                $param_data=$data;
                if($stmt->execute()):
                $stmt->store_result();
                $stmt->bind_result($this->id_kelas, $this->nama_kelas);
                $stmt->fetch();
                if($stmt->num_rows==1):
                return true;
                else: 
                return false;
                endif;
                endif;
                endif; 
                $stmt->close();
                }
                public function updateKelas($id_kelas, $nama_kelas){
                $query ="update kelas set id_kelas='$id_kelas', nama_kelas='$nama_kelas' WHERE id='$data'";
                mysqli_query($this->conn, $query);
                return 1; 
                }
                public function deleteKelas($data){
                $sql="DELETE FROM kelas WHERE id_kelas=?";
                if($stmt=$this->prepare($sql)):
                $stmt->bind_param("i",$param_data);
                $param_data=$data;
                if($stmt->execute()):
                return true;
                else: 
                return false;
                endif;
                endif;
                $stmt->close();
                }
               }

            // class untuk nilai
            class Nilai extends Connection{
                public function prepare($data){
                $perintah = $this->conn->prepare($data);
                if(!$perintah)die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                return $perintah;
                }
                public function query($data){
                $perintah = $this->conn->query($data);
                if(!$perintah)die("Terjadi kesalahan pada query statement".$this->conn->error);
                return $perintah;
                }
                public function insertKelas($id_kelas, $nama_kelas){
                $query ="INSERT INTO nilai (nis, nama_kelas) values ('$id_kelas','$nama_kelas')";
                mysqli_query($this->conn, $query);
                return 1; 
                }
                public function tampilNilai(){
                $sql="SELECT nilai.id_nilai, siswa.nama, mata_pelajaran.nama_mapel, nilai.nilai FROM nilai INNER JOIN siswa ON nilai.nis = siswa.nis INNER JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel WHERE nilai.id_nilai= id_nilai";
                $perintah=$this->query($sql);
                return $perintah;
                }

                public function detailDataNilai($data){
                    $sql="SELECT id_nilai, nis, id_mapel, nilai FROM nilai WHERE id_nilai=?";
                    if($stmt=$this->conn->prepare($sql)):
                    $stmt->bind_param("i",$param_data);
                    $param_data=$data;
                    if($stmt->execute()):
                    $stmt->store_result();
                    $stmt->bind_result($this->id_nilai, $this->nis, $this->id_mapel, $this->nilai);
                    $stmt->fetch();
                    if($stmt->num_rows==1):
                    return true;
                    else: 
                    return false;
                    endif;
                    endif;
                    endif; 
                    $stmt->close();
                    }
                    public function updateNilai($id_nilai, $nis, $id_mapel, $nilai) {
                        // Menggunakan prepared statement untuk mencegah SQL Injection
                        $query = "UPDATE nilai SET nis = ?, id_mapel = ?, nilai = ? WHERE id_nilai = ?";
                        $stmt = $this->conn->prepare($query);
                        $stmt->bind_param("iidi", $nis, $id_mapel, $nilai, $id_nilai);
                        if ($stmt->execute()) {
                            return 1;  // Berhasil memperbarui
                        } else {
                            return 0;  // Gagal memperbarui
                        }
                    }
                    public function deleteNilai($data){
                    $sql="DELETE FROM nilai WHERE id_nilai=?";
                    if($stmt=$this->prepare($sql)):
                    $stmt->bind_param("i",$param_data);
                    $param_data=$data;
                    if($stmt->execute()):
                    return true;
                    else: 
                    return false;
                    endif;
                    endif;
                    $stmt->close();
                    }
                    public function searchNilai($keyword) {
                        $sql = "SELECT nilai.id_nilai, siswa.nama, mata_pelajaran.nama_mapel, nilai.nilai 
                                FROM nilai 
                                INNER JOIN siswa ON nilai.nis = siswa.nis 
                                INNER JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel 
                                WHERE siswa.nama LIKE ? OR mata_pelajaran.nama_mapel LIKE ?";
                
                        $stmt = $this->conn->prepare($sql);
                
                        if (!$stmt) {
                            die("Terjadi kesalahan pada prepare statement: " . $this->conn->error);
                        }
                
                        $searchTerm = "%" . $keyword . "%";
                        $stmt->bind_param("ss", $searchTerm, $searchTerm);
                
                        $stmt->execute();
                
                        $result = $stmt->get_result();
                        return $result;
                    }

                   }
                   
                   //class untuk Mapel
                   class Mapel extends Connection{
                    public function prepare($data){
                    $perintah = $this->conn->prepare($data);
                    if(!$perintah)die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                    return $perintah;
                    }
                    public function query($data){
                    $perintah = $this->conn->query($data);
                    if(!$perintah)die("Terjadi kesalahan pada query statement".$this->conn->error);
                    return $perintah;
                    }
                    public function insertMapel($id_mapel, $nama_mapel){
                    $query ="INSERT INTO mata_pelajaran (id_mapel, nama_mapel) values ('$id_mapel','$nama_mapel')";
                    mysqli_query($this->conn, $query);
                    return 1; 
                    }
                    public function tampilMapel(){
                    $sql="SELECT * FROM mata_pelajaran";
                    $perintah=$this->query($sql);
                    return $perintah;
                    }
    
                    public function detailDataMapel($data){
                        $sql="SELECT id_mapel, nama_mapel FROM mata_pelajaran WHERE id_mapel=?";
                        if($stmt=$this->conn->prepare($sql)):
                        $stmt->bind_param("i",$param_data);
                        $param_data=$data;
                        if($stmt->execute()):
                        $stmt->store_result();
                        $stmt->bind_result($this->id_kelas, $this->nama_kelas);
                        $stmt->fetch();
                        if($stmt->num_rows==1):
                        return true;
                        else: 
                        return false;
                        endif;
                        endif;
                        endif; 
                        $stmt->close();
                        }
                        public function updateMapel($id_mapel, $nama_mapel){
                        $query ="update mata_pelajran set id_mapel='$id_mapel', nama_mapel='$nama_mapel' WHERE id_mapel='$data'";
                        mysqli_query($this->conn, $query);
                        return 1; 
                        }
                        public function deleteMapel($data){
                        $sql="DELETE FROM mata_pelajaran WHERE id_mapel=?";
                        if($stmt=$this->prepare($sql)):
                        $stmt->bind_param("i",$param_data);
                        $param_data=$data;
                        if($stmt->execute()):
                        return true;
                        else: 
                        return false;
                        endif;
                        endif;
                        $stmt->close();
                        }


                       }
        

                       //class untuk abensi

                       

                       class Absensi extends Connection{
                        public function prepare($data){
                        $perintah = $this->conn->prepare($data);
                        if(!$perintah)die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                        return $perintah;
                        }
                        public function query($data){
                        $perintah = $this->conn->query($data);
                        if(!$perintah)die("Terjadi kesalahan pada query statement".$this->conn->error);
                        return $perintah;
                        }
                        public function tampilAbsensi(){
                            $sql = "SELECT absensi.id_absensi, siswa.nama, absensi.tanggal, absensi.status
                                    FROM absensi
                                    INNER JOIN siswa ON absensi.nis = siswa.nis WHERE absensi.id_absensi= id_absensi";
                            $perintah = $this->query($sql);
                            return $perintah;
                        }
        
                        public function detailDataAbsensi($data){
                            $sql="SELECT id_absensi, nis, tanggal, status FROM absensi WHERE id_absensi=?";
                            if($stmt=$this->conn->prepare($sql)):
                            $stmt->bind_param("i",$param_data);
                            $param_data=$data;
                            if($stmt->execute()):
                            $stmt->store_result();
                            $stmt->bind_result($this->id_absensi, $this->nis, $this->tanggal, $this->status);
                            $stmt->fetch();
                            if($stmt->num_rows==1):
                            return true;
                            else: 
                            return false;
                            endif;
                            endif;
                            endif; 
                            $stmt->close();
                            }
                            public function updateAbsensi($id_absensi, $nis, $tanggal, $status) {
                                // Pastikan status yang diberikan valid
                                $valid_status = ['hadir', 'tidak hadir', 'izin', 'sakit'];
                                if (!in_array($status, $valid_status)) {
                                    return 0; // Status tidak valid
                                }
                            
                                // Query untuk memperbarui data absensi
                                $query = "UPDATE absensi 
                                          SET nis='$nis', tanggal='$tanggal', status='$status' 
                                          WHERE id_absensi='$id_absensi'";
                            
                                // Eksekusi query
                                if (mysqli_query($this->conn, $query)) {
                                    return 1;  // Berhasil memperbarui
                                } else {
                                    return 0;  // Gagal memperbarui
                                }
                            }
                            
                            public function deleteAbsensi($data){
                            $sql="DELETE FROM absensi WHERE id_absensi=?";
                            if($stmt=$this->prepare($sql)):
                            $stmt->bind_param("i",$param_data);
                            $param_data=$data;
                            if($stmt->execute()):
                            return true;
                            else: 
                            return false;
                            endif;
                            endif;
                            $stmt->close();
                            }
                            public function searchAbsensi($keyword){
                                $sql = "SELECT absensi.id_absensi, siswa.nama, absensi.tanggal, absensi.status
                                        FROM absensi
                                        INNER JOIN siswa ON absensi.nis = siswa.nis 
                                        WHERE siswa.nama LIKE ? OR absensi.status LIKE ? ";
                                $stmt = $this->conn->prepare($sql);
                            
                                // Periksa jika prepare statement gagal
                                if (!$stmt) {
                                    die("Terjadi kesalahan pada prepare statement: " . $this->conn->error);
                                }
                            
                                // Gunakan hanya 2 parameter karena query hanya memiliki 2 placeholder
                                $searchTerm = "%" . $keyword . "%";
                                $stmt->bind_param("ss", $searchTerm, $searchTerm);
                            
                                // Eksekusi statement
                                $stmt->execute();
                            
                                // Ambil hasil
                                $result = $stmt->get_result();
                                return $result;
                            }
                           }
                            


            // class untuk Buku
               class Siswa extends Connection{
                public function prepare($data){
                $perintah = $this->conn->prepare($data);
                if(!$perintah)die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                return $perintah;
                }
                public function query($data){
                $perintah = $this->conn->query($data);
                if(!$perintah)die("Terjadi kesalahan pada query statement".$this->conn->error);
                return $perintah;
                }
                public function insertPetugas($nama, $username, $password, $telp, $level){
                $query ="INSERT INTO buku (id, username, password, level) values ('$username','$password','$level')";
                mysqli_query($this->conn, $query);
                return 1; 
                }
                public function tampilSiswa(){
                $sql="SELECT siswa.nis, siswa.nama, siswa.tanggal_lahir, siswa.alamat, kelas.nama_kelas FROM siswa 
                LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas";
                $perintah=$this->query($sql);
                return $perintah;
                }
                public function detailDataSiswa($data){
                $sql="SELECT nis, nama, tanggal_lahir, alamat, id_kelas FROM siswa WHERE nis=?";
                if($stmt=$this->conn->prepare($sql)):
                $stmt->bind_param("i",$param_data);
                $param_data=$data;
                if($stmt->execute()):
                $stmt->store_result();
                $stmt->bind_result($this->nis, $this->nama, $this->tanggal_lahir, $this->alamat, $this->id_kelas);
                $stmt->fetch();
                if($stmt->num_rows==1):
                return true;
                else: 
                return false;
                endif;
                endif;
                endif; 
                $stmt->close();
                }
                public function updateSiswa($nis, $nama, $tanggal_lahir, $alamat, $id_kelas) {
                    // Query untuk memperbarui data siswa
                    $query = "UPDATE siswa SET nis='$nis', nama='$nama', tanggal_lahir='$tanggal_lahir', alamat='$alamat', id_kelas='$id_kelas' WHERE nis='$nis'";
                    
                    // Eksekusi query
                    if (mysqli_query($this->conn, $query)) {
                        return 1;  // Berhasil memperbarui
                    } else {
                        return 0;  // Gagal memperbarui
                    }
                }
                public function deleteSiswa($data){
                $sql="DELETE FROM siswa WHERE nis=?";
                if($stmt=$this->prepare($sql)):
                $stmt->bind_param("i",$param_data);
                $param_data=$data;
                if($stmt->execute()):
                return true;
                else: 
                return false;
                endif;
                endif;
                $stmt->close();
                }

                //public function searchSiswa($keyword){
                    //$sql = "SELECT siswa.nis, siswa.nama, siswa.tanggal_lahir, siswa.alamat, kelas.nama_kelas FROM siswa LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE siswa.nama LIKE ? OR siswa.nis LIKE ?";
                   // $stmt = $this->conn->prepare($sql);
                    //if (!$stmt) {
                     //   die("Terjadi kesalahan pada prepare statement".$this->conn->error);
                   // }
                    //$searchTerm = "%" . $keyword . "%";
                    //$stmt->bind_param("ssssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
                    //$stmt->execute();
                    //$result = $stmt->get_result();
                    //return $result;
               // }
                
               //}

               public function searchSiswa($keyword){
                $sql = "SELECT siswa.nis, siswa.nama, siswa.tanggal_lahir, siswa.alamat, kelas.nama_kelas 
                        FROM siswa 
                        LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas 
                        WHERE siswa.nama LIKE ? OR siswa.nis LIKE ?";
                $stmt = $this->conn->prepare($sql);
            
                // Periksa jika prepare statement gagal
                if (!$stmt) {
                    die("Terjadi kesalahan pada prepare statement: " . $this->conn->error);
                }
            
                // Gunakan hanya 2 parameter karena query hanya memiliki 2 placeholder
                $searchTerm = "%" . $keyword . "%";
                $stmt->bind_param("ss", $searchTerm, $searchTerm);
            
                // Eksekusi statement
                $stmt->execute();
            
                // Ambil hasil
                $result = $stmt->get_result();
                return $result;
            }       
        }
?>