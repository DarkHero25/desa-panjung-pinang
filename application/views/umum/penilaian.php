<!-- Main content -->

<section class="content bg-light">
  <div class="container">
    <div class="row mt-5">
      <div class="col-md-12 mt-5">
        <h3 class="fw-bold">Form Penilian</h3>
      </div>
      <div class="col-md-12">
        <form>
          <fieldset disabled>
            <div class="mb-3">
              <label for="disabledTextInput" class="form-label">Nama Penduduk</label>
              <input type="text" id="disabledTextInput" class="form-control" value="<?= $data['nama']; ?>">
            </div>
            <div class="mb-3">
              <label for="disabledTextInput" class="form-label">NIK</label>
              <input type="text" id="disabledTextInput" class="form-control" placeholder="NIK" value="<?= $data['nik']; ?>">
            </div>
            <a href="<?php echo base_url('umum/daftar_blt') ?>" class="text-decoration-none">
              <button class="btn btn-info text-light">Kembali</button>
            </a>
          </fieldset>
        </form>
      </div>
      <div class="col-md-12 mt-5">
        <div class="container mt-5">
          <div class="row">
            <h3 class="fw-bold">Penilaian</h3>
            <div class="col-md-12">
              <div class="progress" role="progressbar" aria-label="Info striped example" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar progress-bar-striped bg-info" style="width: 50%" id="progress-bar"></div>
              </div>
            </div>
            <div class="col-md-12 mt-4">
              <?php $items = explode(',', $data['penilaian']); ?>
              <form action="<?php echo site_url('penilaian/tambah/') . $id; ?>" method="post" enctype="multipart/form-data">
                <div id="select-1">
                  <div class="mb-3">
                    <label class="form-label text-secondary">Pendapatan Perbulan</label>
                    <select class="form-select" aria-label="Default select example" name="pendapatan" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[0] == '1') ? 'selected' : ''; ?>>Rp.200.000 - Rp.400.000</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[0] == '2') ? 'selected' : ''; ?>>Rp.500.000 - Rp.700.000</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[0] == '3') ? 'selected' : ''; ?>>Rp.800.000 - Rp.1000.000</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[0] == '4') ? 'selected' : ''; ?>> > Rp.1.000.000</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label text-secondary">Pekerjaan</label>
                    <select class="form-select" aria-label="Default select example" name="pekerjaan" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[1] == '1') ? 'selected' : ''; ?>>Tidak Berkerja</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[1] == '2') ? 'selected' : ''; ?>>Buruh</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[1] == '3') ? 'selected' : ''; ?>>Petani</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[1] == '4') ? 'selected' : ''; ?>> Swasta</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label text-secondary">Jumlah Keluarga yang Tinggal</label>
                    <select class="form-select" aria-label="Default select example" name="tempat_tinggal" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[2] == '1') ? 'selected' : ''; ?>>1 – 3 orang</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[2] == '2') ? 'selected' : ''; ?>>4 orang</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[2] == '3') ? 'selected' : ''; ?>>5 orang</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[2] == '4') ? 'selected' : ''; ?>> > 6 orang</option>
                    </select>
                  </div>
                  <div class="d-flex justify-content-end">
                    <button class="btn btn-info text-light" onclick="nextSelect(event)">Next -></button>
                  </div>
                </div>
                <div id="select-2" style="display: none;">
                  <div class="mb-3">
                    <label class="form-label">Pendidikan</label>
                    <select class="form-select" aria-label="Default select example" name="pendidikan" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[3] == '1') ? 'selected' : ''; ?>>Tidak Sekolah/Tidak Tamat SD</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[3] == '2') ? 'selected' : ''; ?>>SD</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[3] == '3') ? 'selected' : ''; ?>>SMP</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[3] == '4') ? 'selected' : ''; ?>>SMA/SMK/PT</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Usia</label>
                    <select class="form-select" aria-label="Default select example" name="usia" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[4] == '1') ? 'selected' : ''; ?>>20 -30 Tahun</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[4] == '2') ? 'selected' : ''; ?>>30 -40 Tahun</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[4] == '3') ? 'selected' : ''; ?>>40 -50 Tahun</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[4] == '4') ? 'selected' : ''; ?>> > 60 orang</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Kesehatan</label>
                    <select class="form-select" aria-label="Default select example" name="kesehatan" required>
                      <option value="">-- Pilih --</option>
                      <option value="1" <?= (isset($type) && $type == 'edit' && $items[5] == '1') ? 'selected' : ''; ?>>Normal</option>
                      <option value="2" <?= (isset($type) && $type == 'edit' && $items[5] == '2') ? 'selected' : ''; ?>>Disabilitas</option>
                      <option value="3" <?= (isset($type) && $type == 'edit' && $items[5] == '3') ? 'selected' : ''; ?>>Ibu hamil/menyusui</option>
                      <option value="4" <?= (isset($type) && $type == 'edit' && $items[5] == '4') ? 'selected' : ''; ?>>Penyakit Kronis</option>
                    </select>
                  </div>

                  <div class="d-flex justify-content-between">
                    <button class="btn btn-info text-light" onclick="backSelect(event)"><- Back</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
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
<script>
  let select1 = document.getElementById("select-1");
  let select2 = document.getElementById("select-2");
  let progressBar = document.getElementById("progress-bar");

  function nextSelect(event) {
    // Ambil semua input dari halaman 1
    let inputs = select1.querySelectorAll("select[required]");

    // Flag untuk mengecek apakah ada yang tidak valid
    let isValid = true;

    // Loop semua input dan cek apakah ada yang kosong
    inputs.forEach(function(input) {
      if (!input.checkValidity()) {
        isValid = false;
        // Tampilkan pesan validasi bawaan browser
        input.reportValidity();
      }
    });

    // Jika semua valid, pindah ke halaman 2
    if (isValid) {
      event.preventDefault();
      select1.style.display = "none";
      select2.style.display = "block";
      progressBar.style.width = "100%";
    } else {
      // Jika tidak valid, cegah perpindahan halaman
      event.preventDefault();
      event.stopPropagation();
    }
  }

  function backSelect(event) {
    event.preventDefault();
    event.stopPropagation();
    select1.style.display = "block";
    select2.style.display = "none";
    progressBar.style.width = "50%";
  }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>