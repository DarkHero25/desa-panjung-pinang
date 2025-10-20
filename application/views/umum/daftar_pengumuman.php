<!-- Main content -->
<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">
      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Data Pengumuman </h4>
          </div>
          <div class="container mt-4 mb-2">
            <a href="<?= base_url('umum/tambah_pengumuman'); ?>" class="text-decoration-none">
              <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                  <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5" />
                  <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z" />
                </svg>
                Tambah Pengumuman
              </button>
            </a>
          </div>
          <div class="col-md-12 pb-5">
            <div class="box " style="margin-top: 10px">
              <div class="box-body">
                <div class="table-responsive">
                  <style>
                    .pagination>li>a {
                      background: none;
                      color: #666;
                      text-decoration: none;
                    }

                    /*  */
                    .paginate_button .active {
                      background: blue;
                    }
                  </style>
                  <?= $this->session->flashdata('pesan'); ?>
                  <table class="table table-bordered table-hover table-striped" id="example1">
                    <thead>
                      <tr>
                        <th style="width: 10%;">No</th>
                        <th>Judul</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($data as $d) :
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $d->judul; ?></td>
                          <td class="text-center">
                            <img src="<?= base_url('assets/pengumuman/') . $d->gambar; ?>" class="img-preview mt-3" width="200px">
                          </td>
                          <td><?= $d->tanggal; ?></td>
                          <td class="text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center">
                              <a href="<?= site_url('pengumuman/form_edit/') . $d->id . '?type=edit'; ?>" class="text-decoration-none">
                                <img src="<?= base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="30px">
                              </a>
                              <a href="<?= site_url('pengumuman/hapus/') . $d->id; ?>"
                                class="text-decoration-none"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <img src="<?= base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="30px">
                              </a>

                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<!-- Include jQuery and Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>