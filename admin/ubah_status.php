<?php
include('config_query.php');
$db = new database();

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Mapping status dari URL ke enum database
    $status_map = [
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai'
    ];

    if (array_key_exists($status, $status_map)) {
        $status_db = $status_map[$status];
        $query = "UPDATE orders SET status = '$status_db' WHERE id = '$id'";
        $result = $db->koneksi->query($query);

        if ($result) {
            echo "<script>alert('Status berhasil diupdate'); window.location.href='kelola_pesanan.php';</script>";
        } else {
            echo "<script>alert('Gagal update status'); window.location.href='kelola_pesanan.php';</script>";
        }
    } else {
        echo "<script>alert('Status tidak valid'); window.location.href='kelola_pesanan.php';</script>";
    }
} else {
    echo "<script>alert('Parameter tidak lengkap'); window.location.href='kelola_pesanan.php';</script>";
}
?>