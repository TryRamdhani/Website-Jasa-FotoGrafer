<?php
include('template/header.php');
?>
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="gallery.php">Gallery Foto Kami</a> /</span>
        Tambah
        data
    </h4>

    <div class="row">
        <!-- Form controls -->
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Tambah Gambar Baru</h4>
                </div>
                <div class="card-body">
                    <form action="proses_aksi_gallery.php?aksi=add" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-9">
                            </div>

                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Deskripsi*</label>
                                <textarea class="form-control summernote" name="deskripsi"
                                    id="exampleFormControlTextarea1" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">kategori*</label>
                                <input type="text" name="kategori" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Masukan Kategori Foto" required />
                            </div>
                            <div class="mb-3">
                                <label for="uploadHeader" class="form-label">Foto Gallery*</label>
                                <input type="file" name="gambar" class="form-control" id="uploadHeader" required />
                                <small class="text-danger">Max Size 5Mb, ext. png, jpg, jpeg</small>
                            </div>


                        </div>
                </div>
                <hr>
                <div class="mb-3 float-end">
                    <a href="gallery.php" class="btn btn-danger">Batalkan</a>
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