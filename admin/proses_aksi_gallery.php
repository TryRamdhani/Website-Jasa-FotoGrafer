<?php
include('config_query.php');
$db = new database();
session_start();
$id = $_SESSION['id'];
$aksi = $_GET['aksi'];

if ($aksi == "add") {
    // Insert Data
    if ($_FILES["gambar"]["name"] != '') {
        $tmp = explode('.', $_FILES['gambar']['name']);
        $ext = end($tmp);
        $filename = $tmp[0];
        $allowed_ext = array("jpg", "png", "jpeg");

        if (in_array($ext, $allowed_ext)) {
            if ($_FILES["gambar"]["size"] <= 5120000) {
                $name = $filename . '_' . rand() . '.' . $ext;
                $path = "../gallery/" . $name;
                $uploaded = move_uploaded_file($_FILES["gambar"]["tmp_name"], $path);

                if ($uploaded) {
                    $insertData = $db->tambah_data_gallery(
                        $path,
                        $_POST["deskripsi"],
                        $_POST["kategori"],
                        date("Y-m-d H:i:s")
                    );


                    if ($insertData) {
                        echo "<script>alert('Data berhasil ditambahkan');document.location.href = 'gallery.php';</script>";
                    } else {
                        echo "<script>alert('Upss!! Data Gagal Di Tambahkan');document.location.href = 'gallery.php';</script>";
                    }
                } else {
                    echo "<script>alert('Upss!! upload file gagal');document.location.href = 'tambah_data_gallery.php';</script>";
                }
            } else {
                echo "<script>alert('Ukuran gambar lebih dari 5Mb!');document.location.href = 'tambah_data_gallery.php';</script>";
            }
        } else {
            echo "<script>alert('File yang diupload bukan extension yang diizinkan!');document.location.href = 'tambah_data_gallery.php';</script>";
        }
    } else {
        echo "<script>alert('Silahkan pilih file gambar');document.location.href = 'tambah_data_gallery.php';</script>";
    }

} elseif ($aksi == "delete") {
    $id = $_GET['id'];
    if (!empty($id)) {
        $data = $db->get_by_idgallery(id: $id);
        // Operasi Hapus File
        if (file_exists('../gallery/' . $data['gambar']) && $data['gambar']) {
            unlink('../gallery/' . $data['gambar']);
        }
        $deleteData = $db->delete_data_gallery($id);
        if ($deleteData) {
            echo "<script>alert('Data Berhasil di Hapus!'); document.location.href = 'gallery.php'; </script>";
        } else {
            echo "<script>alert('Data Gagal di Hapus!');document.location.href = 'gallery.php'; </script>";
        }
    } else {
        echo "<script>alert('Anda belum memilih gallery');document.location.href = 'gallery.php';</script>";
    }
} else {
    echo "<script>alert('Anda tidak mendapatkan akses untuk operasi ini!');document.location.href = 'gallery.php';</script>";
}
?>