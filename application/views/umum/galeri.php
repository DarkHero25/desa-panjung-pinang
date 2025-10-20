<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh; padding-top: 60px;">
  <div class="row ms-4 me-4 ">
    <!--  -->
    <div class="col-md-12">
      <h2 class="color-blue fw-bold pt-5 ">
        Galeri
      </h2>
      <div class="container mt-5">
        <div class="row justify-content-center">
          <?php foreach ($data as $d): ?>
            <div class="col-md-4 p-2 d-flex align-items-stretch">
              <div class="bg-light shadow flex-fill">
                <img class="text-center p-2 w-100" src="<?= base_url('assets/galeri/') . $d->gambar; ?>" style="object-fit: cover; height: 200px;">
                <h6 class="p-3"><?= $d->judul; ?></h6>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <!--  -->

  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>