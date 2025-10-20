<!-- Main content -->

<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">

      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Data Keluarga <?= $kk['username'] ?></h4>
          </div>
          <div class="container mt-4 mb-2">
            <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;" data-toggle="modal" data-target="#tambahMasyarakatModal">
              <img src="<?php echo base_url('assets/image/right-round-xxl 1.png') ?>" class="user-image" width="22px">
              Tambah Keluarga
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
                    <?php echo $this->session->flashdata('pesan'); ?>
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Status</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php
                      $no = 1;
                      foreach ($masyarakat as $m) :
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?php echo $m->username; ?></td>
                          <td><?php echo $m->nama; ?></td>
                          <td><?php echo $m->nik; ?></td>
                          <td><?php echo $m->sebagai; ?></td>
                          <td><?php echo $m->alamat; ?></td>
                          <td class="d-flex justify-content-center">
                            <?php
                            if ($m->penilaian != null) : ?>
                              <!--  -->
                              <a href="#" class="text-decoration-none">
                                <div class="text-light text-center ps-2 pe-2" style="background-color: #7A7A7A;">Terseleksi</div>
                              </a>
                              <!--  -->
                            <?php else : ?>
                              <!--  -->
                              <a href="#" class="text-decoration-none">
                                <div class="text-light text-center bg-success  ps-2 pe-2">
                                  Penilaian
                                </div>
                              </a>
                              <!--  -->
                            <?php endif; ?>
                          </td>
                          <td>
                            <a href="#" data-toggle="modal" data-target="#editMasyarakatModal<?php echo $m->id; ?>">
                              <img src="<?php echo base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="22px">
                            </a>
                            <a href="<?php echo base_url('umum/hapus_keluarga/') . $m->id . '/' . $m->id_pengaju; ?>" class="text-decoration-none">
                              <img src="<?php echo base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="22px">
                            </a>

                            <!-- The Modal -->
                            <div class="modal fade" id="editMasyarakatModal<?php echo $m->id; ?>">
                              <div class="modal-dialog">
                                <div class="modal-content">

                                  <!-- Modal Header -->
                                  <div class="modal-header">
                                    <h4 class="modal-title">Edit </h4>
                                  </div>

                                  <!-- Modal Body -->
                                  <div class="modal-body">
                                    <?php echo form_open_multipart('umum/edit_keluarga/' . $m->id_pengaju); ?>
                                    <label class="form-label">Nama</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                          <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                        </svg>
                                      </span>
                                      <input name="nama" type="text" class="form-control" placeholder="Masukan Nama Anda" aria-describedby="basic-addon1" value="<?= $m->nama; ?>" />
                                    </div>
                                    <label class="form-label">NIK</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
                                          <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
                                          <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
                                        </svg>
                                      </span>
                                      <input name="nik" type="text" class="form-control" placeholder="Masukan Nomor NIK" aria-describedby="basic-addon1" value="<?= $m->nik; ?>" />
                                    </div>
                                    <label class="form-label">Nama Bank</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
                                          <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
                                          <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
                                        </svg>
                                      </span>
                                      <input name="bank" type="text" class="form-control" placeholder="Masukan Nama Bank" aria-describedby="basic-addon1" value="<?= $m->bank; ?>" />
                                    </div>
                                    <label class="form-label">Nomor Rekening</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
                                          <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
                                          <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
                                        </svg>
                                      </span>
                                      <input name="no_rekening" type="text" class="form-control" placeholder="Masukan Nomor Nomor Rekening" aria-describedby="basic-addon1" value="<?= $m->no_rekening; ?>" />
                                    </div>
                                    <div class="mb-2">
                                      <label class="form-label">Jenis Kelamin</label>
                                      <select class="form-select" name="jk">
                                        <option selected>Pilih Jenis Kelamin</option>
                                        <?php foreach ($jk_options as $jk) : ?>
                                          <option value="<?= $jk ?>" <?= (isset($jk) && $jk == $m->jk) ? 'selected' : ''; ?>><?= $jk ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>
                                    <div class="mb-2">
                                      <label class="form-label">Agama</label>
                                      <select class="form-select" name="agama">
                                        <option selected>Pilih Agama</option>
                                        <?php foreach ($agama_options as $agama) : ?>
                                          <option value="<?= $agama ?>" <?= (isset($agama) && $agama == $m->agama) ? 'selected' : ''; ?>><?= $agama ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="mb-2">
                                          <label class="form-label">Tempat Lahir</label>
                                          <input name="tempat_lahir" type="text" class="form-control" placeholder="Masukan Tempat Lahir" value="<?= $m->tempat_lahir; ?>">
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="mb-2">
                                          <label class="form-label">Tanggal Lahir</label>
                                          <input name="tanggal_lahir" type="date" class="form-control" placeholder="Masukan Tanggal Lahir" value="<?= $m->tanggal_lahir; ?>">
                                        </div>
                                      </div>
                                    </div>
                                    <div class="mb-2">
                                      <label class="form-label">Alamat</label>
                                      <textarea name="alamat" id="" class="form-control" placeholder="Masukan Tempat Lahir"> <?= $m->alamat; ?></textarea>
                                    </div>
                                    <label class="form-label">Username</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                          <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                        </svg>
                                      </span>
                                      <input type="text" name="username" class="form-control" placeholder="Masukan Username Anda" aria-describedby="basic-addon1" id="username_edit" value="<?= $m->username; ?>">
                                    </div>
                                    <p id="username_result_edit"></p>
                                    <label class="form-label">Password</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                                          <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                                        </svg>
                                      </span>
                                      <input type="text" name="password" class="form-control" placeholder="Masukan Password Anda" aria-describedby="basic-addon1" required/>
                                    </div>
                                    <label class="form-label"> Nomor WA</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                          <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                                        </svg>
                                      </span>
                                      <input type="text" name="email" class="form-control" placeholder="Masukan Nomor WA Anda" aria-describedby="basic-addon1" value="<?= $m->email; ?>" />
                                    </div>
                                    <label class="form-label">Sebagai</label>
                                    <div class="input-group mb-2">
                                      <span class="input-group-text" id="basic-addon2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                                          <path d="M8 0a4 4 0 1 0 0 8A4 4 0 0 0 8 0zm0 9a6.978 6.978 0 0 0-5.25 2.283C3.5 12.333 5.333 14 8 14c2.667 0 4.5-1.667 5.25-2.717A6.978 6.978 0 0 0 8 9z" />
                                        </svg>
                                      </span>
                                      <select name="sebagai" class="form-control" aria-describedby="basic-addon2" required>
                                        <option value="" disabled <?php echo empty($m->sebagai) ? 'selected' : ''; ?>>Pilih Sebagai</option>
                                        <option value="Ayah" <?php echo ($m->sebagai === 'Ayah') ? 'selected' : ''; ?>>Ayah</option>
                                        <option value="Ibu" <?php echo ($m->sebagai === 'Ibu') ? 'selected' : ''; ?>>Ibu</option>
                                        <option value="Anak" <?php echo ($m->sebagai === 'Anak') ? 'selected' : ''; ?>>Anak</option>
                                      </select>
                                    </div>

                                    <div class="mb-3">
                                      <button class="btn btn-primary rounded-pill w-100">Edit</button>
                                    </div>
                                    <?php echo form_close(); ?>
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
        <h4 class="modal-title">Tambah Masyarakat</h4>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <?php echo form_open_multipart('umum/input_keluarga/' . $kk['id']); ?>
        <label class="form-label">Nama</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
              <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg>
          </span>
          <input name="nama" type="text" class="form-control" placeholder="Masukan Nama Anda" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">NIK</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
              <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
              <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
            </svg>
          </span>
          <input name="nik" type="text" class="form-control" placeholder="Masukan Nomor NIK" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">Nama Bank</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
              <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
              <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
            </svg>
          </span>
          <input name="bank" type="text" class="form-control" placeholder="Masukan Nama Bank" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">Nomor Rekening</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
              <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
              <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
            </svg>
          </span>
          <input name="no_rekening" type="text" class="form-control" placeholder="Masukan Nomor Nomor Rekening" aria-describedby="basic-addon1" required />
        </div>
        <div class="mb-2">
          <label class="form-label">Jenis Kelamin</label>
          <select class="form-select" name="jk" required>
            <option selected>Pilih Jenis Kelamin</option>
            <?php foreach ($jk_options as $jk) : ?>
              <option value="<?= $jk ?>"><?= $jk ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Agama</label>
          <select class="form-select" name="agama" required>
            <option selected>Pilih Agama</option>
            <?php foreach ($agama_options as $agama) : ?>
              <option value="<?= $agama ?>"><?= $agama ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-2">
              <label class="form-label">Tempat Lahir</label>
              <input name="tempat_lahir" type="text" class="form-control" placeholder="Masukan Tempat Lahir" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-2">
              <label class="form-label">Tanggal Lahir</label>
              <input name="tanggal_lahir" type="date" class="form-control" placeholder="Masukan Tanggal Lahir" required>
            </div>
          </div>
        </div>
        <div class="mb-2">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" id="" class="form-control" placeholder="Masukan Tempat Lahir" required></textarea>
        </div>
        <label class="form-label">Username</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
              <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg>
          </span>
          <input type="text" name="username" class="form-control" placeholder="Masukan Username Anda" aria-describedby="basic-addon1" id="username_ajax" required>
        </div>
        <p id="username_result"></p>
        <label class="form-label">Password</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
              <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
            </svg>
          </span>
          <input type="text" name="password" class="form-control" placeholder="Masukan Password Anda" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">Nomor WA</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
            </svg>
          </span>
          <input type="text" name="email" class="form-control" placeholder="Masukan Nomor WA Anda" aria-describedby="basic-addon1" required />
        </div>
        <label class="form-label">Sebagai</label>
        <div class="input-group mb-2">
          <span class="input-group-text" id="basic-addon2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
              <path d="M8 0a4 4 0 1 0 0 8A4 4 0 0 0 8 0zm0 9a6.978 6.978 0 0 0-5.25 2.283C3.5 12.333 5.333 14 8 14c2.667 0 4.5-1.667 5.25-2.717A6.978 6.978 0 0 0 8 9z" />
            </svg>
          </span>
          <select name="sebagai" class="form-control" aria-describedby="basic-addon2" required>
            <option value="" disabled selected>Pilih Sebagai</option>
            <option value="Ayah">Ayah</option>
            <option value="Ibu">Ibu</option>
            <option value="Anak">Anak</option>
          </select>
        </div>


        <div class="mb-3">
          <button class="btn btn-primary rounded-pill w-100">Tambah</button>
        </div>
        <?php echo form_close(); ?>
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
          url: "<?php echo base_url('umum/check_username'); ?>",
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
          url: "<?php echo base_url('umum/check_username'); ?>",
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