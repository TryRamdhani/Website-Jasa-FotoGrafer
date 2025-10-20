<?php
include('config_query.php');
$db = new database();
session_start();
$id = $_SESSION['id'];
$aksi = $_GET['aksi'];

if ($aksi == "add") {
    // Insert Data
    if ($_FILES["header"]["name"] != '') {
        $tmp = explode('.', $_FILES['header']['name']); // Memecah nama file dan extension
        $ext = end($tmp); // Mengambil extension
        $filename = $tmp[0]; // Mengambil nilai nama file tanpa extension
        $allowed_ext = array("jpg", "png", "jpeg");

        if (in_array($ext, $allowed_ext)) { // Cek validasi extension
            if ($_FILES["header"]["size"] <= 5120000) { // cek ukuran gambar, maks 5mb
                $name = $filename . '_' . rand() . '.' . $ext; // Rename nama file gambar
                $path = "../files/" . $name; // lokasi upload file
                $uploaded = move_uploaded_file($_FILES["header"]["tmp_name"], $path); // Memindahkan file

                if ($uploaded) {
                    $insertData = $db->tambah_data_layanan(
                        $_POST["nama_layanan"],
                        $_POST["deskripsi"],
                        $_POST["harga"],
                        durasi: $_POST["durasi"],
                        created_by: $id,
                        gambar_upload: $path
                    ); // Query insert data

                    if ($insertData) {
                        echo "<script>alert('Data berhasil ditambahkan');document.location.href = 'layanan.php';</script>";
                    } else {
                        echo "<script>alert('Upss!! Data Gagal Di Tambahkan');document.location.href = 'layanan.php';</script>";
                    }
                } else {
                    echo "<script>alert('Upss!! upload file gagal');document.location.href = 'tambah_data.php';</script>";
                }
            } else {
                echo "<script>alert('Ukuran gambar lebih dari 5Mb!');document.location.href = 'tambah_data.php';</script>";
            }
        } else {
            echo "<script>alert('File yang diupload bukan extension yang diizinkan!');document.location.href = 'tambah_data.php';</script>";
        }
    } else {
        echo "<script>alert('Silahkan pilih file gambar');document.location.href = 'tambah_data.php';</script>";
    }
} elseif ($aksi == "update") {
    $id = $_POST['id'];

    if (!empty($id)) {
        $data = $db->get_by_id($id);
        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!');document.location.href='layanan.php';</script>";
            exit();
        }

        if ($_FILES['gambar']['name'] != '') { // Cek apakah upload gambar baru
            // Hapus file lama
            if (file_exists('../files/' . $data['gambar']) && $data['gambar']) {
                unlink('../files/' . $data['gambar']);
            }

            // Proses upload file baru
            $tmp = explode('.', $_FILES["gambar"]["name"]);
            $ext = strtolower(end($tmp));
            $filename = $tmp[0];
            $allowed_ext = array("jpg", "png", "jpeg");

            if (in_array($ext, $allowed_ext)) {
                if ($_FILES["gambar"]["size"] <= 5120000) {
                    $name = $filename . '_' . rand() . '.' . $ext;
                    $path = "../files/" . $name;
                    $uploaded = move_uploaded_file($_FILES["gambar"]["tmp_name"], $path);

                    if ($uploaded) {
                        $updateData = $db->update_data_layanan(
                            $_POST["nama_layanan"],
                            $_POST["deskripsi"],
                            $_POST["harga"],
                            $_POST["durasi"],
                            $id, // created_by kita anggap tetap pakai id session (opsional)
                            $name,
                            $id
                        );

                        if ($updateData) {
                            echo "<script>alert('Data Berhasil Diubah!');document.location.href='layanan.php';</script>";
                        } else {
                            echo "<script>alert('Data Gagal Diubah!');document.location.href='layanan.php';</script>";
                        }
                    } else {
                        echo "<script>alert('Upload file gagal!');document.location.href='edit.php?id=$id';</script>";
                    }
                } else {
                    echo "<script>alert('Ukuran gambar lebih dari 5Mb!');document.location.href='edit.php?id=$id';</script>";
                }
            } else {
                echo "<script>alert('File bukan format yang diizinkan!');document.location.href='edit.php?id=$id';</script>";
            }
        } else {
            // Tidak upload file baru
            $updateData = $db->update_data_layanan(
                $_POST["nama_layanan"],
                $_POST["deskripsi"],
                $_POST["harga"],
                $_POST["durasi"],
                $id, // created_by tetap pakai id session (opsional)
                'not_set',
                $id
            );

            if ($updateData) {
                echo "<script>alert('Data Berhasil Diubah (tanpa ganti gambar)!');document.location.href='layanan.php';</script>";
            } else {
                echo "<script>alert('Data Gagal Diubah!');document.location.href='layanan.php';</script>";
            }
        }
    } else {
        echo "<script>alert('Anda belum memilih Layanan');document.location.href='layanan.php';</script>";
    }
} elseif ($aksi == "delete") {
    $id = $_GET['id'];
    if (!empty($id)) {
        $data = $db->get_by_id($id);
        // Operasi Hapus File
        if (file_exists('../files/' . $data['gambar']) && $data['gambar']) {
            unlink('../files/' . $data['gambar']);
        }
        $deleteData = $db->delete_data($id);
        if ($deleteData) {
            echo "<script>alert('Data Berhasil di Hapus!'); document.location.href = 'layanan.php'; </script>";
        } else {
            echo "<script>alert('Data Gagal di Hapus!');document.location.href = 'layanan.php'; </script>";
        }
    } else {
        echo "<script>alert('Anda belum memilih Layanan');document.location.href = 'layanan.php';</script>";
    }
} else {
    echo "<script>alert('Anda tidak mendapatkan akses untuk operasi ini!');document.location.href = 'layanan.php';</script>";
}
?>