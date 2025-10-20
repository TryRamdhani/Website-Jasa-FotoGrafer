<?php

class database
{
    var $host = 'localhost';
    var $username = "root";
    var $password = "";
    var $database = "db_fotografer";
    var $port = "4306";
    var $koneksi = "";

    function __construct()
    {
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database, $this->port);
        if (mysqli_connect_errno()) {
            echo "Koneksi database Gagal : " . mysqli_connect_error();
        }
    }

    //mengambil data dari tabel admin
    public function get_data_admin($username)
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM admin WHERE username ='$username'");

        return $data;
    }

    // mengambil Data tabel layanan halaman admin
    public function tampil_layanan()
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM layanan");

        if ($data) {
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_array($data)) {
                    $hasil[] = $row;
                }
            } else {
                $hasil = '0';
            }
        }

        return $hasil;
    }

    public function tampil_gallery()
    {
        $data = mysqli_query($this->koneksi, "SELECT * FROM gallery");

        if ($data) {
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_array($data)) {
                    $hasil[] = $row;
                }
            } else {
                $hasil = '0';
            }
        }

        return $hasil;
    }
    // tambah data layanan 
    public function tambah_data_layanan($nama_layanan, $deskripsi, $harga, $durasi, $created_by, $gambar_upload)
    {
        $created_at = date('Y-m-d H:i:s');
        $nama_layanan = mysqli_real_escape_string($this->koneksi, $nama_layanan);
        $deskripsi = mysqli_real_escape_string($this->koneksi, $deskripsi);
        $harga = mysqli_real_escape_string($this->koneksi, $harga);
        $durasi = mysqli_real_escape_string($this->koneksi, $durasi);
        $created_by = mysqli_real_escape_string($this->koneksi, $created_by);

        $query = "INSERT INTO layanan (nama_layanan, deskripsi, harga, durasi, created_at, gambar) VALUES ('$nama_layanan', '$deskripsi', '$harga', '$durasi', '$created_at' , '$gambar_upload')";

        return mysqli_query($this->koneksi, $query);
    }

    public function get_by_id($id)
    {
        $query = mysqli_query($this->koneksi, "SELECT  id, nama_layanan, deskripsi, harga, durasi,gambar,created_at from layanan where id = '$id' ") or die(mysqli_error($this->koneksi));
        return $query->fetch_array();
    }
    public function update_data_layanan($nama_layanan, $deskripsi, $harga, $durasi, $created_by, $gambar_upload, $id)
    {
        $datetime = date("Y-m-d H:i:s");

        $nama_layanan = mysqli_real_escape_string($this->koneksi, $nama_layanan);
        $deskripsi = mysqli_real_escape_string($this->koneksi, $deskripsi);
        $harga = mysqli_real_escape_string($this->koneksi, $harga);
        $durasi = mysqli_real_escape_string($this->koneksi, $durasi);
        $created_by = mysqli_real_escape_string($this->koneksi, $created_by);
        $id = mysqli_real_escape_string($this->koneksi, $id);

        if ($gambar_upload == 'not_set') {
            $query = "UPDATE layanan 
                  SET nama_layanan='$nama_layanan', deskripsi='$deskripsi', harga='$harga', durasi='$durasi', created_at='$datetime' 
                  WHERE id='$id'";
        } else {
            $query = "UPDATE layanan 
                  SET nama_layanan='$nama_layanan', deskripsi='$deskripsi', harga='$harga', durasi='$durasi', gambar='$gambar_upload', created_at='$datetime' 
                  WHERE id='$id'";
        }

        return mysqli_query($this->koneksi, $query);
    }


    // tambah data gallery
    public function tambah_data_gallery($gambar, $deskripsi, $kategori, $created_at)
    {
        // created_at default: jika kosong isi waktu saat ini
        if (empty($created_at)) {
            $created_at = date('Y-m-d H:i:s');
        }

        // Sanitasi input
        $gambar = mysqli_real_escape_string($this->koneksi, $gambar);
        $deskripsi = mysqli_real_escape_string($this->koneksi, $deskripsi);
        $kategori = mysqli_real_escape_string($this->koneksi, $kategori);
        $created_at = mysqli_real_escape_string($this->koneksi, $created_at);

        // Insert tanpa id (karena auto_increment)
        $query = "INSERT INTO gallery (gambar, deskripsi, kategori, created_at) 
              VALUES ('$gambar', '$deskripsi', '$kategori', '$created_at')";

        return mysqli_query($this->koneksi, $query);
    }

    public function get_by_idgallery($id)
    {
        $query = mysqli_query($this->koneksi, "SELECT id, gambar, deskripsi, kategori, created_at from gallery where id = '$id' ") or die(mysqli_error($this->koneksi));
        return $query->fetch_array();
    }
    public function update_gallery($id, $gambar, $deskripsi, $kategori, $created_at)
    {
        $datetime = date("Y-m-d H:i:s");

        $id = mysqli_real_escape_string($this->koneksi, $id);
        $gambar = mysqli_real_escape_string($this->koneksi, $gambar);
        $deskripsi = mysqli_real_escape_string($this->koneksi, $deskripsi);
        $kategori = mysqli_real_escape_string($this->koneksi, $kategori);
        $created_at = mysqli_real_escape_string($this->koneksi, $created_at);

        if ($gambar == 'not_set') {
            $query = "UPDATE gallery 
                  SET gambar='$gambar', deskripsi='$deskripsi', kategori='$kategori', created_at='$datetime' 
                  WHERE id='$id'";
        } else {
            $query = "UPDATE layanan 
                 SET gambar='$gambar', deskripsi='$deskripsi', kategori='$kategori', created_at='$datetime' 
                  WHERE id='$id'";
        }

        return mysqli_query($this->koneksi, $query);
    }



    // dellete data gallery
    public function delete_data_gallery($id)
    {
        // Hapus semua orders yang menggunakan layanan_id = $id
        mysqli_query($this->koneksi, "DELETE FROM gallery where id = '$id'") or die(mysqli_error($this->koneksi));

        // Baru hapus data dari tabel layanan
        $query = mysqli_query($this->koneksi, "DELETE FROM gallery WHERE id = '$id'") or die(mysqli_error($this->koneksi));
        return $query;
    }

    // dellete data layanan
    public function delete_data($id)
    {
        // Hapus semua orders yang menggunakan layanan_id = $id
        mysqli_query($this->koneksi, "DELETE FROM orders WHERE layanan_id = '$id'") or die(mysqli_error($this->koneksi));

        // Baru hapus data dari tabel layanan
        $query = mysqli_query($this->koneksi, "DELETE FROM layanan WHERE id = '$id'") or die(mysqli_error($this->koneksi));
        return $query;
    }


    public function count_orders($status = null)
    {
        $query = "SELECT COUNT(*) as count FROM orders";
        if ($status) {
            $query .= " WHERE status = '$status'";
        }
        $result = mysqli_query($this->koneksi, $query) or die(mysqli_error($this->koneksi));
        $row = mysqli_fetch_assoc($result);
        return $row['count'];
    }

    public function get_all_orders()
    {
        $query = "
        SELECT 
            o.*, 
            l.nama_layanan 
        FROM 
            orders o 
        LEFT JOIN 
            layanan l ON o.layanan_id = l.id 
        ORDER BY 
            o.tanggal_pesan DESC
    ";

        $data = mysqli_query($this->koneksi, $query);

        if ($data && mysqli_num_rows($data) > 0) {
            $hasil = [];
            while ($row = mysqli_fetch_assoc($data)) {
                $hasil[] = $row;
            }
            return $hasil;
        }

        return [];
    }


    public function count_gallery_items()
    {
        $query = "SELECT COUNT(*) as count FROM gallery";
        $result = mysqli_query($this->koneksi, $query) or die(mysqli_error($this->koneksi));
        $row = mysqli_fetch_assoc($result);
        return $row['count'];
    }
}