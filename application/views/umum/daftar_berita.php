<!-- Main content -->
<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">
      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Data Berita </h4>
          </div>
          <div class="container mt-4 mb-2">
            <a href="<?= base_url('umum/tambah_berita'); ?>" class="text-decoration-none">
              <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                  <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5" />
                  <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z" />
                </svg>
                Tambah Berita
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
                        <th>Kategori</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($data as $d) :
                        // Trim the description to a maximum of 10 words
                        $deskripsiArray = explode(' ', strip_tags($d->deskripsi)); // Split by spaces
                        $shortDeskripsi = implode(' ', array_slice($deskripsiArray, 0, 10)) . (count($deskripsiArray) > 10 ? '...' : ''); // Max 10 words
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $d->judul; ?></td>
                          <td>
                            <?php
                            // Find the category name from the $data_kategori array
                            $kategori_name = '';
                            foreach ($data_kategori as $kategori) {
                              if ($kategori->id == $d->id_kategori) {
                                $kategori_name = $kategori->kategori;
                                break; // Exit the loop once found
                              }
                            }
                            echo $kategori_name; // Display the category name
                            ?>
                          </td>
                          <td class="text-center">
                            <img src="<?= base_url('assets/berita/') . $d->gambar; ?>" class="img-preview mt-3" width="200px">
                          </td>
                          <td><?= $d->tanggal; ?></td>
                          <td><?= $shortDeskripsi; ?>
                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#detailModal<?= $d->id; ?>">
                              <img src="<?= base_url('assets/image/detail.png') ?>" style="width: 130px;"></small>
                            </a>
                          </td>
                          <td class="text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center">
                              <a href="<?= site_url('berita/form_edit/') . $d->id . '?type=edit'; ?>" class="text-decoration-none">
                                <img src="<?= base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="30px">
                              </a>
                              <a href="<?= site_url('berita/hapus/') . $d->id; ?>"
                                class="text-decoration-none"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <img src="<?= base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="30px">
                              </a>

                            </div>
                          </td>
                        </tr>
                        <!-- Modal for full description -->
                        <div class="modal fade" id="detailModal<?= $d->id; ?>" tabindex="-1" aria-labelledby="detailModalLabel<?= $d->id; ?>" aria-hidden="true">
                          <div class="modal-dialog  modal-xl">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="detailModalLabel<?= $d->id; ?>">Detail Deskripsi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <?= $d->deskripsi; ?>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      <?php endforeach; ?>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="container ">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Data Kategori Berita</h4>
          </div>
          <div class="container mt-4 mb-2">
            <!-- Button to Open Modal -->
            <a href="#" data-bs-toggle="modal" data-bs-target="#addCategoryModal" class="text-decoration-none">
              <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                  <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5" />
                  <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z" />
                </svg>
                Tambah Kategori
              </button>
            </a>

            <!-- Modal -->
            <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryModalLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form id="addCategoryForm" action="<?= base_url('kategori/tambah') ?>" method="POST">
                      <div class="mb-3">
                        <label for="kategori" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" required>
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                  </div>
                  </form>
                </div>
              </div>
            </div>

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
                  <?= $this->session->flashdata('pesan_kategori'); ?>
                  <table class="table table-bordered table-hover table-striped" id="data_kategori">
                    <thead>
                      <tr>
                        <th style="width: 10%;">No</th>
                        <th>Kategori</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($data_kategori as $d) :
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $d->kategori; ?></td>
                          <td class="text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center">
                              <!-- Edit Button -->
                              <a href="#" data-bs-toggle="modal" data-bs-target="#editCategoryModal<?= $d->id; ?>" class="text-decoration-none">
                                <img src="<?= base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="30px">
                              </a>


                              <a href="<?= site_url('kategori/hapus/') . $d->id; ?>"
                                class="text-decoration-none"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <img src="<?= base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="30px">
                              </a>

                            </div>
                          </td>
                        </tr>
                        <!-- Modal for full description -->
                        <div class="modal fade" id="detailModal<?= $d->id; ?>" tabindex="-1" aria-labelledby="detailModalLabel<?= $d->id; ?>" aria-hidden="true">
                          <div class="modal-dialog  modal-xl">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="detailModalLabel<?= $d->id; ?>">Detail Deskripsi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <?= $d->deskripsi; ?>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editCategoryModal<?= $d->id; ?>" tabindex="-1" aria-labelledby="editCategoryModalLabel<?= $d->id; ?>" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="editCategoryModalLabel<?= $d->id; ?>">Edit Kategori</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form id="editCategoryForm<?= $d->id; ?>" action="<?= site_url('kategori/edit/' . $d->id) ?>" method="POST">
                                  <div class="mb-3">
                                    <label for="kategori<?= $d->id; ?>" class="form-label">Kategori</label>
                                    <input type="text" class="form-control" id="kategori<?= $d->id; ?>" name="kategori" value="<?= $d->kategori; ?>" required>
                                  </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                              </div>
                              </form>
                            </div>
                          </div>
                        </div>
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
<script>
  $(document).ready(function() {
    $('#data_kategori').DataTable();
  });
</script>