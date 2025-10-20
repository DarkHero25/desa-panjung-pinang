<!-- Main content -->

<section class="bg-dark pading-top-home">
  <div class="row">
    <div class="col-12 col-md-12 bg-dark d-flex align-items-center justify-content-center" style="margin-top: 80px; min-height: 100vh;">
      <div class="row ">
        <div class="col-md-12 ">
          <div class="container">
            <?php echo $this->session->flashdata('pesan'); ?>
          </div>
        </div>
        <div class="col-md-6 d-flex align-items-center">
          <div class="row">
            <h2 class="text-light fw-bold ps-5 pe-4">WEBSITE DESA TANJUNG PINANG</h2>
            <h5 class="text-light ps-5 pe-4">WEBSITE RESMI DESA TANJUNG PINANG - KECAMTAN MUARA SAMU</h5>
          </div>
        </div>
        <div class="col-md-6 text-center d-flex align-items-center justify-content-center text-center">
          <img src="<?php echo base_url('assets/image/bg-1.png') ?>" class="user-image me-2" style="width: 90%;">
        </div>
      </div>
    </div>
    <!-- <div class="col-md-12 ms-5 mt-3 btn-home">
        <a href="<?php echo base_url('umum/profil_desa') ?>">
          <button class="btn btn-secondary" style="width: 120px;">Selengkapnya</button>
        </a>
      </div> -->
    <!--  -->
    <div class="col-md-12 bg-kuning ">
      <h2 class="text-center color-blue fw-bold pt-4 ">
        Informasi Berita
      </h2>
      <div class="row">
        <div class="col-md-12">
          <div id="carouselExampleControlsNoTouching" class="carousel slide" data-bs-touch="false">
            <div class="carousel-inner">
              <?php
              // Urutkan data berita berdasarkan tanggal terbaru
              usort($data_berita, function ($a, $b) {
                return strtotime($b->tanggal) - strtotime($a->tanggal);
              });

              // Bagi data berita ke dalam kelompok 2 berita per item
              $chunked_berita = array_chunk($data_berita, 2);
              foreach ($chunked_berita as $index => $berita_group) :
              ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                  <div class="row">
                    <?php foreach ($berita_group as $berita) : ?>
                      <div class="col-md-6">
                        <div class="container p-5 d-flex flex-column h-100">
                          <a href="<?= base_url('berita/detail/' . $berita->id) ?>" class="text-decoration-none d-flex flex-column h-100">
                            <div class="pb-5 bg-gray d-flex flex-column h-100" style="border-radius: 90px;">
                              <img src="<?= base_url('assets/berita/' . $berita->gambar) ?>" class="w-100 flex-shrink-0" style="border-radius: 90px; height: 300px; object-fit: cover;">
                              <div class="container pt-4 ps-5 pe-5 mt-auto">
                                <small class="text-dark"><?= date('d M Y', strtotime($berita->tanggal)) ?></small>
                                <h4 class="text-dark fw-semibold"><?= $berita->judul ?></h4>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="prev">
              <span class="carousel-control-prev-icon me-5 bg-secondary rounded-2" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="next">
              <span class="carousel-control-next-icon ms-5 bg-secondary rounded-2" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--  -->
    <div class="col-md-12 bg-gray pt-4 pb-4">
      <div class="row">
        <!-- Pengumuman Section -->
        <div class="col-md-6">
          <div style="padding-left: 80px;">
            <h2 class="color-blue fw-bold pt-4">Pengumuman</h2>
            <img src="<?= base_url('assets/image/line-home.png') ?>" style="width: 100px;">
          </div>
          <div class="row mt-4">
            <?php
            // Urutkan data_pengumuman berdasarkan tanggal terbaru
            usort($data_pengumuman, function ($a, $b) {
              return strtotime($b->tanggal) - strtotime($a->tanggal);
            });

            // Batasi hanya 3 pengumuman terbaru
            $pengumuman_terbaru = array_slice($data_pengumuman, 0, 3);

            // Tampilkan pengumuman
            foreach ($pengumuman_terbaru as $d) : ?>
              <div class="col-md-12 mb-2">
                <div class="ms-5 me-5">
                  <a href="<?= base_url('pengumuman/detail/' . $d->id) ?>" class="text-decoration-none">
                    <div class="bg-blue-costum">
                      <h4 class="text-light ps-4 pe-4 pt-4 pb-4">
                        <?= $d->judul ?>
                      </h4>
                    </div>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Agenda Section -->
        <div class="col-md-6">
          <div style="padding-left: 80px;">
            <h2 class="color-blue fw-bold pt-4">Agenda Kegiatan</h2>
            <img src="<?= base_url('assets/image/line-home.png') ?>" style="width: 100px;">
          </div>
          <div class="row mt-4">
            <?php
            // Urutkan data_agenda berdasarkan tanggal terbaru
            usort($data_agenda, function ($a, $b) {
              return strtotime($b->tanggal) - strtotime($a->tanggal);
            });

            // Batasi hanya 3 agenda terbaru
            $agenda_terbaru = array_slice($data_agenda, 0, 3);

            // Tampilkan agenda
            foreach ($agenda_terbaru as $d) : ?>
              <div class="col-md-12 mb-2">
                <div class="ms-5 me-5">
                  <a href="<?= base_url('agenda/detail/' . $d->id) ?>" class="text-decoration-none">
                    <div class="bg-blue-costum">
                      <h4 class="text-light ps-4 pe-4 pt-4 pb-4">
                        <?= $d->judul ?>
                      </h4>
                    </div>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <!--  -->
    <div class="col-md-12 bg-kuning ">
      <h2 class="text-center color-blue fw-bold pt-5 ">
        Galeri Foto & Video
      </h2>
      <div class="row">
        <div class="col-md-12">
          <div id="carouselExampleDark" class="carousel carousel-dark slide">
            <div class="carousel-indicators">
              <?php $total_groups = ceil(count($data_galeri) / 3); ?>
              <?php for ($i = 0; $i < $total_groups; $i++): ?>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-current="true" aria-label="Slide <?= $i + 1 ?>"></button>
              <?php endfor; ?>
            </div>
            <div class="carousel-inner">
              <?php foreach (array_chunk($data_galeri, 3) as $group_key => $group_items): ?>
                <div class="carousel-item <?= $group_key === 0 ? 'active' : '' ?>" data-bs-interval="10000">
                  <div class="container mb-4">
                    <div class="row "> <!-- Rata tengah -->
                      <?php foreach ($group_items as $galeri): ?>
                        <div class="col-md-4">
                          <a href="<?= base_url('umum/galeri') ?>" class="text-decoration-none d-block position-relative">
                            <img src="<?= base_url('assets/galeri/' . $galeri->gambar) ?>" class="img-fluid rounded" style="height: 300px; object-fit: cover;"> <!-- img-fluid untuk responsivitas -->
                            <div class="position-absolute bottom-0 w-100 bg-opacity-75 bg-primary text-white py-2"> <!-- Kelas Bootstrap untuk latar belakang -->
                              <span class="fw-bold ps-3 pe-3"><?= $galeri->judul ?></span>
                            </div>
                          </a>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>


      </div>
    </div>
    <!--  -->
    <div class="col-md-12 bg-kuning p-4 pe-5 ps-5">
      <div class="row bg-gray ">
        <div class="col-md-12">
          <h3 class="fw-bold text-center mt-2">
            DESA TANJUNG PINANG
          </h3>
        </div>
        <div class="col-md-12 text-center">
          <img src="<?php echo base_url('assets/image/line-green.png') ?>">
        </div>
        <div class="col-md-12 text-center mb-4">
          <h4 style="color: #07BA39;">Tentang Kami</h4>
        </div>
        <div class="col-md-7">
          <div class="bg-gray p-2 rounded">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127577.47360364442!2d115.80402260816297!3d-2.230258150754504!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2defe29295970465%3A0x103c6e4d8c284e93!2sTj.%20Pinang%2C%20Kec.%20Muara%20Samu%2C%20Kabupaten%20Paser%2C%20Kalimantan%20Timur!5e0!3m2!1sid!2sid!4v1724233403404!5m2!1sid!2sid" width="100%" height="800" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
        <div class="col-md-5 p-2">
          <div class="p-2">
            <div class="row">
              <div class="col-md-12">
                <h4 class="fw-bold">Desa Tanjung Pinang</h4>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <h5>Bata Desa</h5>
                <div class="row mt-3 mb-1">
                  <div class="col-md-6 ">
                    <h5 class="fw-bold">Utara</h5>
                    <h5>Desa Rantau Atas</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Timur</h5>
                    <h5>Perbatasan Kaltim - Kalsel</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Selatan</h5>
                    <h5>Desa Karangdajoe</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Barat</h5>
                    <h5>Kecamatan Batu Engau</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Kode Pos</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">76252</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Tipologi</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">PERKEBUNAN</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Klasifikasi</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">SWAKARYA</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Kategori</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">MADYA</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Luas Desa</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">108 km</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Jumlah Penduduk</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">3.450 Jiwa</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Kecamatan</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Muara Samu</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Kabupaten</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Paser</h5>
                  </div>
                </div>
                <hr style="border-width: 3px;">
              </div>
              <div class="col-md-12">
                <div class="row ">
                  <div class="col-md-6">
                    <h5>Provinsi</h5>
                  </div>
                  <div class="col-md-6">
                    <h5 class="fw-bold">Kalimantan Timur</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--  -->
  </div>

  <div class="row pt-2 bg-kuning">
    <div class="col-12">
      <span class="text-dark d-block text-center pb-4 fw-bold">Copyright 2024 Desa Tanjung Pinang. All Rights Reserved.</span>
    </div>
  </div>
</section>

<!-- <div class="col-md-12 text-center mt-auto bg-dark  pb-3">
  <span class="d-block text-light">Copyright 2023 Desa Tanjung Pinang. All Rights Reserved.</span>
</div> -->

<!-- jQuery 2.2.3 -->
<script src="<?php echo base_url('assets/') ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- DataTables -->
<script src="<?php echo base_url('assets/') ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url('assets/') ?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="<?php echo base_url('assets/') ?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url('assets/') ?>plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url('assets/') ?>dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url('assets/') ?>dist/js/demo.js"></script>
<!-- PACE -->
<script src="<?php echo base_url('assets/') ?>plugins/pace/pace.min.js"></script>
<!-- Pustaka jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!--  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>

<!-- page script -->
<!-- Pustaka DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>


</body>

</html>