<section class="content bg-kuning" style="height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-12 mt-5">
      <div class="container border p-2" style="margin-top: 100px;">
        <div class="input-group">
          <input class="form-control border-end-0 border" type="search" placeholder="Masukan Nomor NIK Permohonan" id="nik">
          <span class="input-group-append">
            <button class="btn btn-outline-secondary bg-info border-start-0 border-bottom-0 border ms-n5 text-light" type="button" onclick="periksa()">
              <i class="fa fa-search"></i><span style="margin-left: 10px;">Periksa</span>
            </button>
          </span>
        </div>
      </div>
    </div>
    <!--  -->
    <?php if (isset($_GET['nik'])) :
      $nik = isset($_GET['nik']) ? $_GET['nik'] : null;
    ?>
      <div class="col-md-12 mt-3 mb-2 ">
        <div class="container">
          <button class="btn btn-outline-secondary bg-danger border-start-0 border-bottom-0 border ms-n5 text-light" type="button" onclick="bantuan()">
            <i class="fa fa-trash"></i><span style="margin-left: 10px;">Hapus Search</span>
          </button>
        </div>
      </div>
      <div class="col-md-12 ">
        <div class="container ">
          <table class="table table-bordered table-hover table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>No Rekening</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="tabelBantuan"> <?php
                                      $no = 1;
                                      foreach ($bantuan as $row) :
                                      ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $row->nama; ?></td>
                  <td><?= $row->nik; ?></td>
                  <td><?= $row->no_rekening; ?></td>
                  <td>
                    <?php if ($row->status == "Terseleksi") : ?>
                      <!--  -->
                      <?php
                                          $level = $this->session->userdata('level');
                                          if ($level == 'Admin' || $level == 'Sekdes') : ?>
                        <a href="<?php echo base_url('penilaian/form_edit/') . $row->id_pengaju . '?type=edit'; ?>" class="text-decoration-none">
                          <div class="text-light text-center" style="background-color: #7A7A7A;">
                            <?= $row->status; ?>
                          </div>
                        </a>
                      <?php else : ?>
                        <div class="text-light text-center" style="background-color: #7A7A7A;">
                          <?= $row->status; ?>
                        </div>
                      <?php endif; ?>
                      <!--  -->
                    <?php else : ?>
                      <!--  -->
                      <?php
                                          $level = $this->session->userdata('level');
                                          if ($level == 'Admin' || $level == 'Sekdes') : ?>
                        <a href="<?php echo base_url('umum/penilaian/') . $row->id_pengaju; ?>" class="text-decoration-none">
                          <div class="text-light text-center" style="background-color: #19E753;">
                            <?= $row->status; ?>
                          </div>
                        </a>
                      <?php else : ?>
                        <div class="text-light text-center" style="background-color: #19E753;">
                          <?= $row->status; ?>
                        </div>
                      <?php endif; ?>
                      <!--  -->
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
    <!--  -->
    <div class="col-md-12">
      <div class="container">
        <div class="row">
          <div class="col-md-6 mt-3 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
              <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
            </svg>
            <span>Daftar Nama Penerima BLT</span>
          </div>
          <div class="col-md-6 mt-3 mb-3 d-flex justify-content-end align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="ms-3 bi bi-bar-chart-line-fill" viewBox="0 0 16 16">
              <path d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1z" />
            </svg>
            <span class="ms-2"> Pemohon</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12 mb-5" style="z-index: 999;">
      <div class="container">
        <div class="accordion accordion-flush" id="accordionFlushExample">
          <?php
          $level = $this->session->userdata('level');
          if ($level == 'Admin' || $level == 'Sekdes') : ?>
            <div class="accordion-item">
              <h2 class="accordion-header bg-gray">
                <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                  Masyarakat
                </button>
              </h2>
              <div id="flush-collapseTwo" class="accordion-collapse collapse border" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="<?php echo base_url('umum/daftar_kk') ?>" class="text-decoration-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Daftar Kartu Keluarga
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kk ?> +</a>
                </div>
              </div>
              <div id="flush-collapseTwo" class="accordion-collapse collapse border" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="<?php echo base_url('umum/daftar_masyarakat') ?>" class="text-decoration-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Data Masyarakat
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_masyarakat ?> +</a>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <!--  -->
          <?php if ($this->session->userdata('id')) : ?>
            <!-- Blok untuk user yang login -->
            <div class="accordion-item">
              <h2 class="accordion-header bg-gray">
                <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsetree" aria-expanded="false" aria-controls="flush-collapsetree">
                  Daftar BTL
                </button>
              </h2>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-collapsetree" class="accordion-collapse collapse border" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/tahun_blt') ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Setting Tahun BLT
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_tahun ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
              <?php foreach ($tahun as $tahun): ?>
                <div id="flush-collapsetree" class="accordion-collapse collapse border" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/daftar_blt?id_tahun=') . $tahun->id ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Tahun : <?= $tahun->tahun ?> - Batas Pendaftaran (<?= date('d M Y', strtotime($tahun->tgl_mulai)) ?> - <?= date('d M Y', strtotime($tahun->tgl_batas)) ?>)
                    </a>
                    <?php
                    // Hitung jumlah bantuan berdasarkan id_tahun
                    $this->db->where('id_tahun', $tahun->id);
                    $count = $this->db->count_all_results('bantuan');
                    ?>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count ?> +</a> <!-- Menampilkan jumlah bantuan -->
                  </div>
                </div>
              <?php endforeach; ?>

            </div>

          <?php else : ?>
            <!-- Blok untuk user yang tidak login -->
            <div class="accordion-item">
              <h2 class="accordion-header bg-gray">
                <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsetree" aria-expanded="false" aria-controls="flush-collapsetree">
                  Daftar BTL
                </button>
              </h2>
              <?php foreach ($tahun as $tahun): ?>
                <div id="flush-collapsetree" class="accordion-collapse collapse border" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Tahun : <?= $tahun->tahun ?> - Batas Pendaftaran (<?= date('d M Y', strtotime($tahun->tgl_mulai)) ?> - <?= date('d M Y', strtotime($tahun->tgl_batas)) ?>)
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_tahun ?> +</a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>

  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script>
  function periksa() {
    var nik = document.getElementById('nik').value;
    window.location.href = '<?php echo base_url('umum/bantuan'); ?>?nik=' + nik;
  }
</script>
<script>
  function bantuan() {
    window.location.href = '<?php echo base_url('umum/bantuan'); ?>';
  }
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Ambil nilai 'nik' dari URL
    var urlParams = new URLSearchParams(window.location.search);
    var nik = urlParams.get('nik');

    // Filter tabel berdasarkan nilai 'nik'
    if (nik) {
      var rows = document.getElementById('tabelBantuan').getElementsByTagName('tr');
      var found = false; // Untuk menandai apakah ada baris yang cocok

      for (var i = 0; i < rows.length; i++) {
        var cell = rows[i].getElementsByTagName('td')[2]; // Index 2 karena kolom NIK ada di posisi ke-3 (indeks dimulai dari 0)
        if (cell) {
          var cellValue = cell.textContent || cell.innerText;
          if (cellValue.includes(nik)) {
            rows[i].style.display = ''; // Tampilkan baris jika nilai NIK mengandung nilai 'nik'
            found = true; // Set found menjadi true karena ada baris yang cocok
          } else {
            rows[i].style.display = 'none'; // Sembunyikan baris jika nilai NIK tidak mengandung nilai 'nik'
          }
        }
      }

      // Jika tidak ada baris yang cocok, tambahkan baris kosong atau pesan
      if (!found) {
        var tableBody = document.getElementById('tabelBantuan');
        var emptyRow = tableBody.insertRow();
        var cell = emptyRow.insertCell();
        cell.colSpan = 5; // Sesuaikan dengan jumlah kolom dalam tabel
        cell.textContent = 'Data tidak ditemukan untuk NIK ' + nik;
        cell.style.textAlign = 'center';
      }
    }
  });
</script>