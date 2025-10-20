<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh; padding-top: 60px;">
  <div class="row ms-4 me-4 ">
    <!--  -->
    <div class="col-md-12 mb-4">
      <div class="mt-5">
        <div class="row">
          <div class="col-md-9 ">
            <div class="container">
              <h2 class="color-blue fw-bold ">
                <?= $data['judul']; ?>
              </h2>
              <div class="d-flex align-items-center ">
                <img class="" src="<?php echo base_url('assets/image/calender.png') ?>" style="width: 25px;">
                <h5 class="ms-2 mt-1 color-blue"><?= $data['tanggal']; ?></h5>
              </div>
              <img class="text-center p-2 w-100" src="<?= base_url('assets/pengumuman/') . $data['gambar']; ?>">

            </div>
          </div>
          <div class="col-md-3 ">
            <div class="row">
              <div class="col-md-12">
                <ul class="bg-light shadow list-group list-group-flush">
                  <li class="list-group-item fw-bold" style="border-top: 2px solid black;">
                    Pengumuman Terakhir
                  </li>
                  <!--  -->
                  <?php
                  $no = 1;
                  usort($data_all, function ($a, $b) {
                    return strtotime($b->tanggal) - strtotime($a->tanggal); // Sort by date
                  });

                  // Get the last 5 items from the sorted $data array
                  $lastFiveData = array_slice($data_all, 0, 5); // Take the first 5 after sorting

                  foreach ($lastFiveData as $d) :
                  ?>
                    <li class="list-group-item">
                      <a href="<?= base_url('pengumuman/detail/' . $d->id) ?>" class="text-decoration-none">
                        <div class="row">
                          <div class="col-md-5">
                            <img class="text-center w-100" src="<?= base_url('assets/pengumuman/') . $d->gambar; ?>">
                            <div class="d-flex align-items-center justify-content-center mt-1">
                              <img src="<?php echo base_url('assets/image/calender.png') ?>" style="width: 15px;" class="me-2">
                              <p class="color-blue mb-0 text-sm "><?= $d->tanggal; ?></p>
                            </div>
                          </div>
                          <div class="col-md-7">
                            <p class="color-blue fw-bold ">
                              <?= $d->judul; ?>
                            </p>

                          </div>
                        </div>
                      </a>
                    </li>

                  <?php endforeach; ?>
                  <!--  -->
                </ul>
              </div>
              <hr class="mt-5 mb-5">
            </div>
          </div>
          <hr>
        </div>
      </div>
    </div>
    <!--  -->

  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>