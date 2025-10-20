<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-12 mt-5">
      <div class="container border p-2" style="margin-top: 100px;">
        <div class="input-group">
          <input class="form-control border-end-0 border" type="search" placeholder="Masukan Nama Pada Surat Permohonan" id="nama">
          <span class="input-group-append">
            <button class="btn btn-outline-secondary bg-info border-start-0 border-bottom-0 border ms-n5 text-light" type="button" onclick="periksa()">
              <i class="fa fa-search"></i><span style="margin-left: 10px;">Periksa</span>
            </button>
          </span>
        </div>
      </div>
    </div>
    <!--  -->
    <?php if (isset($_GET['nama'])) :
      $nama = isset($_GET['nama']) ? $_GET['nama'] : null;
    ?>
      <div class="col-md-12 mt-3 mb-2 ">
        <div class="container">
          <button class="btn btn-outline-secondary bg-danger border-start-0 border-bottom-0 border ms-n5 text-light" type="button" onclick="pelayanan()">
            <i class="fa fa-trash"></i><span style="margin-left: 10px;">Hapus Search</span>
          </button>
        </div>
      </div>
      <div class="col-md-12">
        <div class="container">
          <table class="table table-bordered table-hover table-striped">
            <thead>
              <tr>
                <th style="width: 10%;">No</th>
                <th>Nama</th>
                <th>Status</th>
                <th class="text-center">Surat</th>
              </tr>
            </thead>
            <tbody id="tabelBantuan">
              <?php
              $no = 1;
              if (!empty($data)) {
                foreach ($data as $d) :
              ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo ($d->source_table == "usaha") ? $d->pemilik : $d->nama; ?></td>
                    <td>
                      <span class="<?php echo ($d->status == 'Acc') ? 'bg-success' : 'bg-warning'; ?> p-2 text-light rounded">
                        <?= $d->status; ?>
                      </span>
                    </td>
                    <?php
                    if ($d->source_table == 'domisili') {
                      $jenis = ' SURAT KETERANGAN DOMISILI';
                    } elseif ($d->source_table == 'kematian') {
                      $jenis = ' SURAT KETERANGAN  KEMATIAN';
                    } elseif ($d->source_table == 'pindah_desa') {
                      $jenis = ' SURAT KETERANGAN PINDAH DESA';
                    } elseif ($d->source_table == 'usaha') {
                      $jenis = ' SURAT KETERANGAN USAHA';
                    } elseif ($d->source_table == 'kehilangan') {
                      $jenis = ' SURAT KETERANGAN KEHILANGAN';
                    } elseif ($d->source_table == 'tidak_mampu') {
                      $jenis = ' SURAT KETERANGAN TIDAK MAMPU';
                    } elseif ($d->source_table == 'rekomendasi') {
                      $jenis = ' SURAT KETERANGAN REKOMENDASI';
                    }
                    ?>
                    <td>
                      <?= $jenis; ?>
                    </td>
                  </tr>
              <?php
                endforeach;
              } else {
                echo '<tr><td colspan="4" class="text-center">Data tidak ditemukan</td></tr>';
              }
              ?>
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
            <span>Pilih pelayanan yang diingginkan</span>
          </div>
          <div class="col-md-6 mt-3 mb-3 d-flex justify-content-end align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart-line-fill" viewBox="0 0 16 16">
              <path d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1z" />
            </svg>
            <span class="ms-2"> Pemohon</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12">
      <div class="container">
        <div class="accordion accordion-flush border" id="accordion1">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-1" aria-expanded="false" aria-controls="flush-1">
                SURAT KETERANGAN DOMISILI
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Domisili Penduduk';
              $url = 'form_domisili';
              $db = 'domisili';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-1" class="accordion-collapse collapse border" data-bs-parent="#accordion1">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Domisili Penduduk
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_domisili ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-1" class="accordion-collapse collapse border" data-bs-parent="#accordion1">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Domisili Penduduk
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_domisili ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-1" class="accordion-collapse collapse border" data-bs-parent="#accordion1">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Domisili Penduduk
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_domisili ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion2">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-2" aria-expanded="false" aria-controls="flush-2">
                SURAT KETERANGAN KEMATIAN
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Kematian';
              $url = 'form_kematian';
              $db = 'kematian';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-2" class="accordion-collapse collapse border" data-bs-parent="#accordion2">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Kematian
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kematian ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-2" class="accordion-collapse collapse border" data-bs-parent="#accordion2">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Kematian
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kematian ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-2" class="accordion-collapse collapse border" data-bs-parent="#accordion2">
                <div class="accordion-body d-flex justify-content-between align-items-center">

                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Kematian
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kematian ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion3">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-3" aria-expanded="false" aria-controls="flush-3">
                SURAT KETERANGAN PINDAH DESA
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Pindah Desa';
              $url = 'form_pindah_desa';
              $db = 'pindah_desa';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-3" class="accordion-collapse collapse border" data-bs-parent="#accordion3">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Pindah Desa
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_pindah_desa ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-3" class="accordion-collapse collapse border" data-bs-parent="#accordion3">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Pindah Desa
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_pindah_desa ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-3" class="accordion-collapse collapse border" data-bs-parent="#accordion3">
                <div class="accordion-body d-flex justify-content-between align-items-center">

                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Pindah Desa
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_pindah_desa ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion4">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-4" aria-expanded="false" aria-controls="flush-4">
                SURAT KETERANGAN USAHA
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Usaha';
              $url = 'form_usaha';
              $db = 'usaha';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-4" class="accordion-collapse collapse border" data-bs-parent="#accordion4">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Usaha
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_usaha ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-4" class="accordion-collapse collapse border" data-bs-parent="#accordion4">
                  <div class="accordion-body d-flex justify-content-between align-items-center">

                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Usaha
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_usaha ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-4" class="accordion-collapse collapse border" data-bs-parent="#accordion4">
                <div class="accordion-body d-flex justify-content-between align-items-center">

                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Usaha
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_usaha ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion6">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-6" aria-expanded="false" aria-controls="flush-6">
                SURAT KETERANGAN KEHILANGAN
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Kehilangan';
              $url = 'form_kehilangan';
              $db = 'kehilangan';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-6" class="accordion-collapse collapse border" data-bs-parent="#accordion6">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Kehilangan
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kehilangan ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-6" class="accordion-collapse collapse border" data-bs-parent="#accordion6">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Kehilangan
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kehilangan ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-6" class="accordion-collapse collapse border" data-bs-parent="#accordion6">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Kehilangan
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_kehilangan ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion8">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-8" aria-expanded="false" aria-controls="flush-8">
                SURAT KETERANGAN TIDAK MAMPU
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Tidak Mampu';
              $url = 'form_tidak_mampu';
              $db = 'tidak_mampu';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-8" class="accordion-collapse collapse border" data-bs-parent="#accordion8">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan tidak mampu
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_tidak_mampu ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-8" class="accordion-collapse collapse border" data-bs-parent="#accordion8">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan tidak mampu
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_tidak_mampu ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-8" class="accordion-collapse collapse border" data-bs-parent="#accordion8">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan tidak mampu
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_tidak_mampu ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
        <div class="accordion accordion-flush border" id="accordion9">
          <div class="accordion-item">
            <h2 class="accordion-header bg-gray">
              <button class="accordion-button collapsed bg-gray fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-9" aria-expanded="false" aria-controls="flush-9">
                SURAT KETERANGAN REKOMENDASI
              </button>
            </h2>
            <?php if ($this->session->userdata('id')) : ?>
              <!--  -->
              <?php
              $level = $this->session->userdata('level');
              $ket = 'Rekomendasi';
              $url = 'form_rekomendasi';
              $db = 'rekomendasi';
              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                <div id="flush-9" class="accordion-collapse collapse border" data-bs-parent="#accordion9">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/dashboard_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Rekomendasi
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_rekomendasi ?> +</a>
                  </div>
                </div>
              <?php else : ?>
                <div id="flush-9" class="accordion-collapse collapse border" data-bs-parent="#accordion9">
                  <div class="accordion-body d-flex justify-content-between align-items-center">
                    <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                      <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="8" />
                      </svg>
                      Surat Keterangan Rekomendasi
                    </a>
                    <a class="text-decoration-none btn-info p-1 text-light"><?= $count_rekomendasi ?> +</a>
                  </div>
                </div>
              <?php endif; ?>
              <!--  -->
            <?php else : ?>
              <!--  -->
              <div id="flush-9" class="accordion-collapse collapse border" data-bs-parent="#accordion9">
                <div class="accordion-body d-flex justify-content-between align-items-center">
                  <a href="#" class="text-decoration-none" onclick="showLoginAlert()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="5" height="5" fill="black" class="bi bi-circle-fill m-1" viewBox="0 0 16 16">
                      <circle cx="8" cy="8" r="8" />
                    </svg>
                    Surat Keterangan Rekomendasi
                  </a>
                  <a class="text-decoration-none btn-info p-1 text-light"><?= $count_rekomendasi ?> +</a>
                </div>
              </div>
              <!--  -->
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script>
  function periksa() {
    var nama = document.getElementById('nama').value;
    window.location.href = '<?php echo base_url('umum/pelayanan'); ?>?nama=' + nama;
  }
</script>
<script>
  function pelayanan() {
    window.location.href = '<?php echo base_url('umum/pelayanan'); ?>';
  }
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Ambil nilai 'nama' dari URL
    var urlParams = new URLSearchParams(window.location.search);
    var nama = urlParams.get('nama');

    // Filter tabel berdasarkan nilai 'nama'
    if (nama) {
      var rows = document.getElementById('tabelBantuan').getElementsByTagName('tr');
      var found = false; // Untuk menandai apakah ada baris yang cocok

      for (var i = 0; i < rows.length; i++) {
        var cell = rows[i].getElementsByTagName('td')[1]; // Index 2 karena kolom nama ada di posisi ke-3 (indeks dimulai dari 0)
        if (cell) {
          var cellValue = cell.textContent || cell.innerText;
          if (cellValue.includes(nama)) {
            rows[i].style.display = ''; // Tampilkan baris jika nilai nama mengandung nilai 'nama'
            found = true; // Set found menjadi true karena ada baris yang cocok
          } else {
            rows[i].style.display = 'none'; // Sembunyikan baris jika nilai nama tidak mengandung nilai 'nama'
          }
        }
      }

      // Jika tidak ada baris yang cocok, tambahkan baris kosong atau pesan
      if (!found) {
        var tableBody = document.getElementById('tabelBantuan');
        var emptyRow = tableBody.insertRow();
        var cell = emptyRow.insertCell();
        cell.colSpan = 5; // Sesuaikan dengan jumlah kolom dalam tabel
        cell.textContent = 'Data tidak ditemukan untuk nama ' + nama;
        cell.style.textAlign = 'center';
      }
    }
  });
</script>