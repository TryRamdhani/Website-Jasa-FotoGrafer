<?php
include('template/header.php');
?>
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="layanan.php">Layanan</a> /</span> Tambah
        data
    </h4>

    <div class="row">
        <!-- Form controls -->
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Tambah Layanan Baru</h4>
                </div>
                <div class="card-body">
                    <form action="proses_aksi.php?aksi=add" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-9">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Nama Layanan*</label>
                                    <input type="text" name="nama_layanan" class="form-control"
                                        id="exampleFormControlInput1" placeholder="Masukan Nama Layanan" required />
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Deskripsi*</label>
                                    <textarea class="form-control summernote" name="deskripsi"
                                        id="exampleFormControlTextarea1" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Harga*</label>
                                    <input type="text" name="harga" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukan Nama Layanan" required />
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Durasi*</label>
                                    <input type="text" name="durasi" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukan Nama Layanan" required />
                                </div>

                            </div>
                            <div class="mb-3">
                                <label for="uploadHeader" class="form-label">Gambar Layanan*</label>
                                <input type="file" name="header" class="form-control" id="uploadHeader" required />
                                <small class="text-danger">Max Size 5Mb, ext. png, jpg, jpeg</small>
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