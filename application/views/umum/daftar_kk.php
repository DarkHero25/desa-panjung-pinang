<!-- Main content -->

<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">

      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Data Kartu Keluarga</h4>
          </div>
          <div class="container mt-4 mb-2">
            <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;" data-toggle="modal" data-target="#tambahMasyarakatModal">
              <img src="<?= base_url('assets/image/right-round-xxl 1.png') ?>" class="user-image" width="22px">
              Tambah Kartu Keluarga
            </button>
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
                  <table class="table table-bordered table-hover table-striped" id="example1">
                    <?= $this->session->flashdata('pesan'); ?>
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>NO KK</th>
                        <th>Foto</th>
                        <th>Keluarga</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php $no = 1;
                      foreach ($user as $m) :
                        $masyarakat = $this->M_umum->tampil_where('masyarakat', 'id', ['id_pengaju' => $m->id]);
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $m->username; ?></td>
                          <td><?= $m->no_kk; ?></td>
                          <td class="text-center">
                            <?php
                            if (isset($m->foto)) :
                            ?>
                              <a class="text-decoration-none" href="#" data-bs-toggle="modal" data-bs-target="#modalFoto<?= $m->id; ?>">
                                <img src="<?php echo base_url('assets/foto/' . $m->foto) ?>" class="user-image" width="100px">
                              </a>
                              <div class="modal fade" id="modalFoto<?= $m->id; ?>" tabindex="-1" aria-labelledby="modalDetailLabel<?= $m->id; ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="modalDetailLabel<?= $m->id; ?>">Detail Foto KK - <?= $m->username; ?></h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                      <img src="<?php echo base_url('assets/foto/' . $m->foto) ?>" class="user-image" width="80%">
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php else : ?>
                              <img src="<?php echo base_url('assets/image/avatar.png') ?>" class="user-image" width="100px">
                            <?php endif; ?>
                          </td>
                          <td class="text-center">
                            <!-- Button untuk membuka modal detail -->
                            <button type="button" class="btn btn-info " data-bs-toggle="modal" data-bs-target="#modalDetail<?= $m->id; ?>"><?= count($masyarakat); ?> Anggota Keluarga</button>
                            <a href="<?= base_url('umum/daftar_keluarga/') . $m->id; ?>" class="btn btn-warning">
                              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                              </svg>
                              Edit Keluarga
                            </a>
                            <!-- Modal untuk masing-masing user -->
                            <div class="modal fade" id="modalDetail<?= $m->id; ?>" tabindex="-1" aria-labelledby="modalDetailLabel<?= $m->id; ?>" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="modalDetailLabel<?= $m->id; ?>">Detail Keluarga - <?= $m->username; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    <table class="table table-striped">
                                      <thead>
                                        <tr>
                                          <th>NIK</th>
                                          <th>Nama</th>
                                          <th>Status</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <?php if (!empty($masyarakat)) : ?>
                                          <?php foreach ($masyarakat as $mas) : ?>
                                            <tr>
                                              <td><?= $mas->nik; ?></td>
                                              <td><?= $mas->nama; ?></td>
                                              <td><?= $mas->sebagai; ?></td>
                                            </tr>
                                          <?php endforeach; ?>
                                        <?php else : ?>
                                          <tr>
                                            <td colspan="3" class="text-center">Tidak ada data keluarga yang terkait.</td>
                                          </tr>
                                        <?php endif; ?>
                                      </tbody>
                                    </table>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!--  -->
                          </td>
                          <td>
                            <a href="#" data-toggle="modal" data-target="#editMasyarakatModal<?= $m->id; ?>">
                              <img src="<?= base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="22px">
                            </a>
                            <a href="<?= base_url('umum/hapus_kk/') . $m->id; ?>" class="text-decoration-none">
                              <img src="<?= base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="22px">
                            </a>

                            <!-- The Modal -->
                            <div class="modal fade" id="editMasyarakatModal<?= $m->id; ?>">
                              <div class="modal-dialog">
                                <div class="modal-content">

                                  <!-- Modal Header -->
                                  <div class="modal-header">
                                    <h4 class="modal-title">Edit Masyarakat</h4>
                                  </div>

                                  <!-- Modal Body -->
                                  <div class="modal-body">
                                    <?= form_open_multipart('umum/edit_kk/' . $m->id); ?>
                                    <label class="form-label">Username</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                          <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                        </svg>
                                      </span>
                                      <input name="username" type="text" class="form-control" placeholder="Masukan Username Anda" aria-describedby="basic-addon1" value="<?= $m->username; ?>" />
                                    </div>
                                    <label class="form-label">No KK</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front" viewBox="0 0 16 16">
                                          <path d="M14 3a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z" />
                                          <path d="M2 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5" />
                                        </svg>
                                      </span>
                                      <input name="no_kk" type="text" class="form-control" placeholder="Masukan No KK Anda" aria-describedby="basic-addon1" value="<?= $m->no_kk; ?>" />
                                    </div>
                                    <label class="form-label">Foto</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-images" viewBox="0 0 16 16">
                                          <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
                                          <path d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2M14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1M2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1z" />
                                        </svg>
                                      </span>
                                      <input name="foto" type="file" class="form-control" id="fotoInput-<?= $m->id ?>" aria-describedby="basic-addon1" />
                                    </div>
                                    <div class="bg-gray text-center">
                                      <img id="fotoPreview-<?= $m->id ?>" src="<?php echo isset($m->foto) ? base_url('assets/foto/' . $m->foto) : base_url('assets/image/avatar.png'); ?>" class="user-image m-3" width="100px" />
                                    </div>

                                    <script>
                                      document.getElementById('fotoInput-<?= $m->id ?>').addEventListener('change', function(event) {
                                        var input = event.target;
                                        var reader = new FileReader();
                                        reader.onload = function() {
                                          var dataURL = reader.result;
                                          var fotoPreview = document.getElementById('fotoPreview-<?= $m->id ?>');
                                          fotoPreview.src = dataURL;
                                        };
                                        reader.readAsDataURL(input.files[0]);
                                      });
                                    </script>
                                    <label class="form-label">Password</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                                          <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                                        </svg>
                                      </span>
                                      <input name="password" type="password" class="form-control" aria-describedby="basic-addon1" placeholder="Masukan Jika Ingin Password Diganti" />
                                    </div>

                                    <div class="mb-3">
                                      <button class="btn btn-primary rounded-pill w-100">Edit</button>
                                    </div>
                                    <?= form_close(); ?>
                                  </div>

                                  <!-- Modal Footer -->
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                  </div>

                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach ?>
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
<!-- The Modal -->
<div class="modal fade" id="tambahMasyarakatModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Kartu Keluarga</h4>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <?= form_open_multipart('umum/tambah_kk/'); ?>
        <label class="form-label">Username</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
              <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg>
          </span>
          <input name="username" type="text" class="form-control" placeholder="Masukan Username Anda" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">No KK</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-front" viewBox="0 0 16 16">
              <path d="M14 3a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z" />
              <path d="M2 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5" />
            </svg>
          </span>
          <input name="no_kk" type="text" class="form-control" placeholder="Masukan No KK Anda" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">Foto</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-images" viewBox="0 0 16 16">
              <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
              <path d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2M14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1M2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1z" />
            </svg>
          </span>
          <input name="foto" type="file" class="form-control" id="fotoInput" aria-describedby="basic-addon1" required />
        </div>
        <div class="bg-gray text-center">
          <img id="fotoPreview" src="<?php echo base_url('assets/image/avatar.png'); ?>" class="user-image m-3" width="100px" />
        </div>

        <script>
          document.getElementById('fotoInput').addEventListener('change', function(event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function() {
              var dataURL = reader.result;
              var fotoPreview = document.getElementById('fotoPreview');
              fotoPreview.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
          });
        </script>
        <label class="form-label">Password</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
              <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
            </svg>
          </span>
          <input name="password" type="password" class="form-control" aria-describedby="basic-addon1" required />
        </div>

        <div class="mb-3">
          <button class="btn btn-primary rounded-pill w-100">Tambah KK</button>
        </div>
        <?= form_close(); ?>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
  $(document).ready(function() {
    $('#username_ajax').on('keyup', function() {
      var username = $(this).val();
      if (username.length >= 3) { // Menambahkan validasi minimal 3 karakter
        $.ajax({
          url: "<?= base_url('umum/check_username'); ?>",
          method: "POST",
          data: {
            username: username
          },
          dataType: "json",
          success: function(response) {
            if (response.status === 'taken') {
              $('#username_result').html('<label class="text-danger">Username Sudah Ada ! !</label>');
            } else if (response.status === 'available') {
              $('#username_result').html('<label class="text-success">Username Belum Ada</label>');
            } else {
              $('#username_result').html('<label class="text-warning">' + response.message + '</label>');
            }
          },
          error: function(xhr, status, error) {
            console.log("AJAX error: Status - " + status + ", Error - " + error + ", Response - " + xhr.responseText);
          }
        });
      } else {
        $('#username_result').html('<label class="text-danger">Username harus memiliki minimal 3 karakter ! !</label>'); // Menampilkan peringatan jika kurang dari 3 karakter
      }
    });
    $('#username_edit').on('keyup', function() {
      var username = $(this).val();
      if (username.length >= 3) { // Menambahkan validasi minimal 3 karakter
        $.ajax({
          url: "<?= base_url('umum/check_username'); ?>",
          method: "POST",
          data: {
            username: username
          },
          dataType: "json",
          success: function(response) {
            if (response.status === 'taken') {
              $('#username_result_edit').html('<label class="text-danger">Username Sudah Ada ! !</label>');
            } else if (response.status === 'available') {
              $('#username_result_edit').html('<label class="text-success">Username Belum Ada</label>');
            } else {
              $('#username_result_edit').html('<label class="text-warning">' + response.message + '</label>');
            }
          },
          error: function(xhr, status, error) {
            console.log("AJAX error: Status - " + status + ", Error - " + error + ", Response - " + xhr.responseText);
          }
        });
      } else {
        $('#username_result_edit').html('<label class="text-danger">Username harus memiliki minimal 3 karakter ! !</label>'); // Menampilkan peringatan jika kurang dari 3 karakter
      }
    });
  });
</script>