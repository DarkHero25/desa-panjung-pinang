<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-12">
      <div class="container mt-5">
        <div class="row">
          <div class="col-md-4 mt-5">
            <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket. '/' . $db; ?>" class="text-decoration-none">
              <div class="bg-blue ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-blue m-0">ARSIP SURAT</h5>
                      <h2 class="m-0"><?php echo $jumlah_surat; ?> SURAT</h2>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <img src="<?php echo base_url('assets/image/d-1.png') ?>" class="user-image ml-3" width="80px">
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <?php
          $level = $this->session->userdata('level');
          if ($level == 'Sekdes') : ?>
            <div class="col-md-4 mt-5">
              <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket. '/' . $db. '/Acc'; ?>" class="text-decoration-none">
                <div class="bg-success ps-3">
                  <div class="bg-gray p-3">
                    <div class="row d-flex align-items-center">
                      <div class="col-md-7 mt-4 mb-4 ps-4">
                        <h5 class="text-success m-0">Surat Di ACC</h5>
                        <h2 class="m-0"><?php echo $jumlah_surat_acc; ?> SURAT</h2>
                      </div>
                      <div class="col-md-5 flex-end text-center">
                        <img src="<?php echo base_url('assets/image/d-3.png') ?>" class="user-image ml-3" width="80px">
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          <?php endif; ?>
          <div class="col-md-4 mt-5">
            <a href="<?php echo base_url('umum/daftar_surat/') . $url . '/' . $ket. '/' . $db. '/Pending'; ?>" class="text-decoration-none">
              <div class="bg-warning ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-warning m-0">PENDING SURAT</h5>
                      <h2 class="m-0"><?php echo $jumlah_surat_pending; ?> SURAT</h2>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <img src="<?php echo base_url('assets/image/d-3.png') ?>" class="user-image ml-3" width="80px">
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>