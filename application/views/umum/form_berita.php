<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="container " style="margin-top: 100px;">
    <a href="<?= base_url('umum/daftar_berita/'); ?>" class="text-decoration-none">
      <button class="btn btn-danger">
        <img src="<?= base_url('assets/image/surat-1.png') ?>" width="20px">
        <span class="pl-2">Kembali</span>
      </button>
    </a>
    <div class="row">
      <div class="col-md-12 mt-4 m-2 p-2" style="background-color: #E3E3E3; border: 1px dotted;">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <h6 class="text-center">
                Form
              </h6>
              <h5 class="text-center fw-bold">
                <?= (isset($type) && $type == 'edit') ? 'Edit' : 'Tambah'; ?> Berita
              </h5>
            </div>
            <div class="col-md-12">
              <hr style="border-top: 2px dotted #000;">
            </div>
            <div class="col-md-12">
              <form action="<?= base_url((isset($type) && $type == 'edit' ? 'berita/edit/' . $data['id'] : 'berita/tambah/')); ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Judul</label>
                      <input type="text" name="judul" class="form-control text-secondary" placeholder="Masukan Judul" value="<?php echo (isset($type) && $type == 'edit') ? $data['judul'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Nama Kategori</label>
                      <select name="id_kategori" class="form-select text-secondary" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($data_kategori as $kategori): ?>
                          <option value="<?= $kategori->id; ?>"
                            <?= (isset($type) && $type == 'edit' && $data['id_kategori'] == $kategori->id) ? 'selected' : ''; ?>>
                            <?= $kategori->kategori; ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Tanggal</label>
                      <input type="date" name="tanggal" class="form-control text-secondary" value="<?php echo (isset($type) && $type == 'edit') ? $data['tanggal'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Gambar</label>
                      <input type="file" name="gambar" id="gambar" class="form-control text-secondary" placeholder="Masukan gambar" onchange="previewImage('gambar', 'gambarPreview')" <?= (isset($type) && $type == 'edit') ? '' : 'required'; ?>>
                      <?php if (isset($type) && $type == 'edit' && !empty($data['gambar'])) : ?>
                        <div class="text-center">
                          <img id="gambarPreview" src="<?php echo base_url('assets/berita/') . $data['gambar']; ?>" alt="gambar Preview" class="img-preview mt-3" width="50%">
                        </div>
                      <?php else : ?>
                        <div class="text-center">
                          <img id="gambarPreview" src="" class="img-preview mt-3" width="50%">
                        </div>
                      <?php endif; ?>
                    </div>
                    <div class="mb-3">
                      <label for="deskripsi" class="form-label">Deskripsi</label>
                      <textarea name="deskripsi" id="deskripsi" class="form-control" required><?= (isset($type) && $type == 'edit') ? $data['deskripsi'] : ''; ?></textarea>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <hr>
                    <button class="btn btn-primary w-100 mb-5" type="submit"><?= (isset($type) && $type == 'edit') ? 'Edit' : 'Tambah'; ?> Berita
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                        <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5" />
                        <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z" />
                      </svg>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
  function previewImage(inputId, imgPreviewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(imgPreviewId);

    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script src="<?php echo base_url('assets/') ?>vendor/ckeditor/ckeditor.js"></script>
<script type="text/javascript">
  CKEDITOR.replace('deskripsi', {
    // filebrowserImageBrowseUrl: '<?php echo base_url('assets/vendor/kcfinder/browse.php'); ?>',
    height: '400px',
    removeButtons: 'Image'
  });
</script>