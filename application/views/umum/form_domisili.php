<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="container " style="margin-top: 100px;">
    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
      <button class="btn btn-danger">
        <img src="<?php echo base_url('assets/image/surat-1.png') ?>" width="20px">
        <span class="pl-2">Kembali</span>
      </button>
    </a>
    <div class="row">
      <div class="col-md-12 mt-4 m-2 p-2" style="background-color: #19E753;">
        <div class="d-flex align-items-center">
          <h5>Silahkan lengkapi kolom dibawah ini dengan data anda yang benar atau Baca Persyaratan terlebih dahulu</h5>
          <h5 class="text-blue ps-2" data-toggle="modal" data-target="#myModal" style="cursor: pointer; \">Disini</h5>
        </div>
      </div>
      <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Masyarakat')): ?>
        <?php
        // Fetch the 'alamat' from the masyarakat table directly in the view
        $id = $_SESSION['id']; // Get the session ID

        // Get the alamat for the current session ID
        $masyarakat = $this->db->get_where('masyarakat', ['id' => $id])->row_array(); // Make sure to adjust 'id' based on your actual primary key column name
        ?>
      <?php endif; ?>
      <div class="col-md-12 mt-4 m-2 p-2" style="background-color: #E3E3E3; border: 1px dotted;">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <h6 class="text-center">
                Formulir Permohonan
              </h6>
              <h5 class="text-center fw-bold">
                Surat Keterangan Domisili Penduduk
              </h5>
            </div>
            <div class="col-md-12">
              <hr style="border-top: 2px dotted #000;">
            </div>
            <div class="col-md-12">
              <h5 class=" fw-bold">
                Data Pemohon
              </h5>
              <hr style="border-top: 2px dotted #000; margin-top:-5px;">
            </div>
            <div class="col-md-12">
              <form action="<?php echo site_url((isset($type) && $type == 'edit' ? 'domisili/edit/' . $data['id'] : 'domisili/tambah/') . '/' . $url . '/' . $ket . '/' . $db); ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <label class="form-label text-secondary">NIK Pemohon</label>
                      <label class="form-label text-secondary">NIK Pemohon</label>
                      <input type="number" name="nik" class="form-control text-secondary" placeholder="Masukan NIK Pemohon" id="nik-input"  value="<?php echo (isset($type) && $type == 'edit') ? $data['nik'] : (isset($masyarakat['nik']) ? $masyarakat['nik'] : ''); ?>">
                      <div class="text-danger mt-2" id="nik-error" style="display: none;">NIK harus lebih dari 15 angka.</div>
                      <div class="text-success mt-2" id="nik-success" style="display: none;">NIK valid.</div>
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Nomor WA</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="number" name="wa" placeholder="Masukan Nomor WA Aktif" class="form-control text-secondary" value="<?php echo (isset($type) && $type == 'edit') ? $data['wa'] : (isset($masyarakat['email']) ? $masyarakat['email'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Nama Pemohon</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="text" name="nama" class="form-control text-secondary" placeholder="Masukan Nama Pemohon" value="<?php echo (isset($type) && $type == 'edit') ? $data['nama'] : (isset($masyarakat['nama']) ? $masyarakat['nama'] : ''); ?>"
                        >
                    </div>
                    <div class="mb-3">
                      <label class="form-label text-secondary">Alamat Domisili</label>
                      <input
                        type="text"
                        name="alamat"
                        placeholder="Masukan Alamat"
                        class="form-control text-secondary"
                        value="<?php echo (isset($type) && $type == 'edit') ? $data['alamat'] : (isset($masyarakat['alamat']) ? $masyarakat['alamat'] : ''); ?>"
                        <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?>>
                    </div>

                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Jenis Kelamin</label>
                      <select
                        <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?>
                        class="form-select"
                        aria-label="Default select example"
                        name="jk">
                        <option value="">-- Pilih --</option>
                        <?php foreach ($jk_options as $jk) : ?>
                          <option
                            value="<?= $jk ?>"
                            <?= (isset($type) && $type == 'edit' && $data['jk'] == $jk) || (isset($masyarakat['jk']) && $masyarakat['jk'] == $jk) ? 'selected' : ''; ?>>
                            <?= $jk ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">RW</label>
                      <select <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> class="form-select" aria-label="Default select example" name="rw">
                        <option value="">-- Pilih --</option>
                        <option value="1" <?= (isset($type) && $type == 'edit' && $data['rw'] == '1') ? 'selected' : ''; ?>>1</option>
                        <option value="2" <?= (isset($type) && $type == 'edit' && $data['rw'] == '2') ? 'selected' : ''; ?>>2</option>
                        <option value="3" <?= (isset($type) && $type == 'edit' && $data['rw'] == '3') ? 'selected' : ''; ?>>3</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">RT</label>
                      <select <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> class="form-select" aria-label="Default select example" name="rt">
                        <option value="">-- Pilih --</option>
                        <option value="1" <?= (isset($type) && $type == 'edit' && $data['rt'] == '1') ? 'selected' : ''; ?>>1</option>
                        <option value="2" <?= (isset($type) && $type == 'edit' && $data['rt'] == '2') ? 'selected' : ''; ?>>2</option>
                        <option value="3" <?= (isset($type) && $type == 'edit' && $data['rt'] == '3') ? 'selected' : ''; ?>>3</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Agama</label>
                      <select
                        <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?>
                        class="form-select"
                        aria-label="Default select example"
                        name="agama">
                        <option value="">-- Pilih --</option>
                        <?php foreach ($agama_options as $agama) : ?>
                          <option
                            value="<?= $agama ?>"
                            <?= (isset($type) && $type == 'edit' && $data['agama'] == $agama) || (isset($masyarakat['agama']) && $masyarakat['agama'] == $agama) ? 'selected' : ''; ?>>
                            <?= $agama ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Tempat Lahir</label>
                      <input
                        <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?>
                        type="text"
                        name="tempat_lahir"
                        class="form-control text-secondary"
                        placeholder="Masukan Tempat Lahir"
                        value="<?php echo (isset($type) && $type == 'edit' && isset($data['tempat_lahir'])) ? $data['tempat_lahir'] : (isset($masyarakat['tempat_lahir']) ? $masyarakat['tempat_lahir'] : ''); ?>">
                    </div>

                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Tanggal Lahir</label>
                      <input
                        <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?>
                        type="date"
                        name="tanggal_lahir"
                        class="form-control text-secondary"
                        value="<?php echo (isset($type) && $type == 'edit') ? $data['tanggal_lahir'] : (isset($masyarakat['tanggal_lahir']) ? $masyarakat['tanggal_lahir'] : ''); ?>">
                    </div>

                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Alamat KTP</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="text" name="alamat_ktp" class="form-control text-secondary" placeholder="Masukan Alamat KTP" value="<?php echo (isset($type) && $type == 'edit') ? $data['alamat_ktp'] : (isset($masyarakat['alamat']) ? $masyarakat['alamat'] : ''); ?>">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">Pekerjaan</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="text" name="pekerjaan" class="form-control text-secondary" placeholder="Masukan Pekerjaan" value="<?php echo (isset($type) && $type == 'edit') ? $data['pekerjaan'] : ''; ?>">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">KTP</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="file" name="ktp" id="ktp" class="form-control text-secondary" placeholder="Masukan KTP" onchange="previewImage('ktp', 'ktpPreview')">
                      <?php if (isset($type) && $type == 'edit' && !empty($data['ktp'])) : ?>
                        <img id="ktpPreview" src="<?php echo base_url('assets/domisili/') . $data['ktp']; ?>" alt="KTP Preview" class="img-preview mt-3" width="200px">
                      <?php else : ?>
                        <img id="ktpPreview" src="" class="img-preview mt-3" width="200px">
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary">KK</label>
                      <input <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Sekdes')): ?>
                        disabled
                        <?php endif; ?> type="file" name="kk" id="kk" class="form-control text-secondary" placeholder="Masukan KK" onchange="previewImage('kk', 'kkPreview')" width="200px">
                      <?php if (isset($type) && $type == 'edit' && !empty($data['kk'])) : ?>
                        <img id="kkPreview" src="<?php echo base_url('assets/domisili/') . $data['kk']; ?>" alt="KK Preview" class="img-preview mt-3" width="200px">
                      <?php else : ?>
                        <img id="kkPreview" src="" class="img-preview mt-3" width="200px">
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <hr>
                    <button class="btn btn-primary w-100 mb-5" type="submit">Kirim Permohonan
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="bi bi-envelope" viewBox="0 0 16 16">
                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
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
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">PERSYARATAN</h5>
      </div>
      <div class="modal-body">
        <p>Syarat-syarat pengurus pengurusan melalui Sistem Pelayanan (Simpel) Desa Tanjung Pinang</p>
        <ul>
          <li>1.Dokumen/Foto/Hasil Scan Kartu Keluarga (KK); dan</li>
          <li>2.Dokumen/Foto/Hasil Scan Kartu Tanda Penduduk (KTP).</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!--  -->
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
  <?php
  $level = $this->session->userdata('level');
  if ($level == 'Admin' || $level == 'Sekdes') : ?>
  <script>
    document.getElementById('nik-input').addEventListener('input', function() {
      var nik = this.value;
      var errorDiv = document.getElementById('nik-error');
      var successDiv = document.getElementById('nik-success');
      var isValid = nik.length > 15;

      // Show or hide the appropriate message
      if (isValid) {
        errorDiv.style.display = 'none';
        successDiv.style.display = 'block';
      } else {
        errorDiv.style.display = 'block';
        successDiv.style.display = 'none';
      }

      // Get all input and select elements in the form
      var formElements = document.querySelectorAll('input, select');

      // Disable or enable all inputs and selects except the NIK input
      formElements.forEach(function(element) {
        if (element.name !== 'nik') {
          element.disabled = !isValid;
        }
      });
    });
  </script>
<?php endif; ?>