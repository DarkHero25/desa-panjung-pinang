<!-- Main content -->

<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">

      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Daftar Tahun</h4>
          </div>
          <div class="col-md-12 mt-4 mb-2">
            <button class="btn text-light text-large" style="background-color: #4D71CF;" data-bs-toggle="modal" data-bs-target="#tambahTahunModal">
              Tambah Tahun
            </button>
          </div>

          <div class="col-md-12 pb-5">
            <div class="box" style="margin-top: 10px">
              <?php echo $this->session->flashdata('pesan'); ?>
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
                  <table class="table table-bordered table-hover table-striped" id="example1">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Batas</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($datas as $data) :
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $data->tahun; ?></td>
                          <td><?= $data->tgl_mulai; ?></td>
                          <td><?= $data->tgl_batas; ?></td>
                          <td class="d-flex justify-content-center">
                            <!-- Edit Button -->
                            <button class="btn btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#editTahunModal<?= $data->id; ?>">
                              <img src="<?php echo base_url('assets/image/edit.png') ?>" class="user-image" width="30px">
                            </button>

                            <!-- Delete Button -->
                            <button class="btn btn-sm  ms-2" data-bs-toggle="modal" data-bs-target="#hapusTahunModal<?= $data->id; ?>">
                              <img src="<?php echo base_url('assets/image/trash.png') ?>" class="user-image" width="30px">
                            </button>
                          </td>
                        </tr>

                        <!-- Edit Tahun Modal -->
                        <div class="modal fade" id="editTahunModal<?= $data->id; ?>" tabindex="-1" aria-labelledby="editTahunModalLabel<?= $data->id; ?>" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="editTahunModalLabel<?= $data->id; ?>">Edit Tahun</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <form action="<?php echo site_url('tahun/edit/' . $data->id); ?>" method="post">
                                <div class="modal-body">
                                  <div class="form-group mt-3">
                                    <label for="tahun">Tahun</label>
                                    <input type="text" name="tahun" class="form-control" value="<?= $data->tahun; ?>" required>
                                  </div>
                                  <div class="form-group mt-3">
                                    <label for="tgl_mulai">Tanggal Mulai</label>
                                    <input type="date" name="tgl_mulai" class="form-control" value="<?= $data->tgl_mulai; ?>" required>
                                  </div>
                                  <div class="form-group mt-3">
                                    <label for="tgl_batas">Tanggal Batas</label>
                                    <input type="date" name="tgl_batas" class="form-control" value="<?= $data->tgl_batas; ?>" required>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>

                        <!-- Hapus Tahun Modal -->
                        <div class="modal fade" id="hapusTahunModal<?= $data->id; ?>" tabindex="-1" aria-labelledby="hapusTahunModalLabel<?= $data->id; ?>" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="hapusTahunModalLabel<?= $data->id; ?>">Hapus Tahun</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <form action="<?php echo site_url('tahun/hapus/' . $data->id); ?>" method="post">
                                <div class="modal-body">
                                  <p>Apakah Anda yakin ingin menghapus tahun <strong><?= $data->tahun; ?> </strong>dan <strong>Semua</strong> Data BLT tahun <strong><?= $data->tahun; ?> </strong> ?</p>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  <button type="submit" class="btn btn-danger">Hapus</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      <?php endforeach ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- Tambah Tahun Modal -->
          <div class="modal fade" id="tambahTahunModal" tabindex="-1" aria-labelledby="tambahTahunModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="tambahTahunModalLabel">Tambah Tahun</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo site_url('tahun/tambah'); ?>" method="post">
                  <div class="modal-body">
                    <div class="form-group">
                      <label for="tahun">Tahun</label>
                      <input type="text" name="tahun" class="form-control" required>
                    </div>
                    <div class="form-group mt-3">
                      <label for="tgl_mulai">Tanggal Mulai</label>
                      <input type="date" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="form-group mt-3">
                      <label for="tgl_batas">Tanggal Batas</label>
                      <input type="date" name="tgl_batas" class="form-control" required>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
                </form>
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