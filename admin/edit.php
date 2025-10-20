<?php
include('template/header.php');
include('config_query.php');
$db = new database();
$id = $_GET['id'];
if (!empty($id)) {
    $data = $db->get_by_id($id);
    if (empty($data)) {
        echo "<script>alert('Id Layanan tidak ditemukan!');document.location.href='layanan.php';</script>";
    }
} else {
    echo "<script>alert('Anda Belum memilih Layanan!');document.location.href='layanan.php';</script>";
}
?>
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="layanan.php">Manajemen Layanan</a> /</span>
        Ubah data</h4>

    <div class="row">
        <!-- Form controls -->
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Ubah Data Layanan baru</h4>
                </div>
                <div class="card-body">

                    <form action="proses_aksi.php?aksi=update" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $data['id']; ?>">
                        <div class="row">
                            <div class="col-lg-9">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Nama Layanan*</label>
                                    <input type="text" name="nama_layanan" class="form-control"
                                        id="exampleFormControlInput1" placeholder="Masukan Nama Layanan" required
                                        value="<?= $data['nama_layanan']; ?>" required />
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Deskripsi*</label>
                                    <textarea class="form-control summernote" name="deskripsi"
                                        id="exampleFormControlTextarea1" rows="3" 
                                         required><?= $data['deskripsi']; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Harga*</label>
                                    <input type="text" name="harga" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukan Nama Layanan" required 
                                         value="<?= $data['harga']; ?>" require/>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Durasi*</label>
                                    <input type="text" name="durasi" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukan Nama Layanan" required 
                                        value="<?= $data['durasi']; ?>" require/>
                                </div>
                            </div>
                            <div class="mb-3">
                                    <label for="uploadHeader" class="form-label">Gambar *</label>
                                    <input type="file" name="header" class="form-control" id="uploadHeader"
                                        <?= ($data['gambar'] == '') ? 'required' : ''; ?> />
                                    <small class="text-danger">Max Size 5Mb, ext. png, jpg, jpeg</small>
                                </div>
                                <div class="mb-3">
                                    <label for="preview" class="form-label">Preview Gambar</label>
                                    <?php
                                    if ($data['gambar'] != "") { ?>
                                        <a href="../files/<?= $data['gambar']; ?>" target="_blank">
                                            <img src="../files/<?= $data['gambar']; ?>" class="img-thumbnail rounded"
                                                style="max-width:160px" alt="">
                                        </a>
                                        <?php
                                    } else {
                                        echo '<i class="text-danger">File Not Set!</i>';
                                    }
                                    ?>
                                </div>
                        </div>
                </div>
                <hr>
                <div class="mb-3 float-end">
                    <a href="layanan.php" class="btn btn-danger">Batalkan</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<!-- / Content -->
<?php
include('template/footer.php');
?>