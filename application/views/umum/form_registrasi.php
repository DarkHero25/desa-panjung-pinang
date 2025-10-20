<!-- Main content -->

<section class="content bg-kuning">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-4 bg-light" style="margin-top: 100px;">
      <div class="row">
        <div class="col-md-12 mt-4">
          <h6 class="text-center fw-bold text-blue">Pendaftaran Akun Masyarakat</h6>
        </div>
        <div class="col-md-12 mt-4">
          <div class="container">
            <?php echo form_open_multipart('umum/registrasi'); ?>
            <label class="form-label">Nama</label>
            <div class="input-group mb-2">
              <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                </svg>
              </span>
              <input name="nama" type="text" class="form-control" placeholder="Masukan Nama Anda" aria-describedby="basic-addon1" />
            </div>
            <label class="form-label">NIK</label>
            <div class="input-group mb-2">
              <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
                  <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
                  <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
                </svg>
              </span>
              <input name="nik" type="text" class="form-control" placeholder="Masukan Nomor NIK" aria-describedby="basic-addon1" />
            </div>
            
            <div class="mb-2">
              <label class="form-label">Jenis Kelamin</label>
              <select class="form-select" name="jk">
                <option selected>Pilih Jenis Kelamin</option>
                <?php foreach ($jk_options as $jk) : ?>
                  <option value="<?= $jk ?>"><?= $jk ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Agama</label>
              <select class="form-select" name="agama">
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
                  <input name="tempat_lahir" type="text" class="form-control" placeholder="Masukan Tempat Lahir">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">Tanggal Lahir</label>
                  <input name="tanggal_lahir" type="date" class="form-control" placeholder="Masukan Tanggal Lahir">
                </div>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" id="" class="form-control" placeholder="Masukan Tempat Lahir"></textarea>
            </div>
            <label class="form-label">Username</label>
            <div class="input-group mb-2">
              <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                </svg>
              </span>
              <input type="text" name="username" class="form-control" placeholder="Masukan Username Anda" aria-describedby="basic-addon1" id="username_ajax">
            </div>
            <p id="username_result"></p>
            <label class="form-label">Password</label>
            <div class="input-group mb-2">
              <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                  <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                </svg>
              </span>
              <input type="text" name="password" class="form-control" placeholder="Masukan Password Anda" aria-describedby="basic-addon1" />
            </div>
            <label class="form-label"> Nomor WA</label>
            <div class="input-group mb-2">
              <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                </svg>
              </span>
              <input type="text" name="email" class="form-control" placeholder="Masukan Nomor WA Anda" aria-describedby="basic-addon1" />
            </div>
            <div class="mb-3">
              <button type="submit" class="btn btn-primary rounded-pill w-100">Login</button>
            </div>
            <div class="row text-center mb-3">
              <div class="col-md-6">
                <span>Sudah Punya Akun ?</span>
              </div>
              <div class="col-md-6">
                <a href="<?php echo base_url('umum/login') ?>" class="text-decoration-none">Masuk Disini</a>
              </div>
            </div>
            <?php echo form_close(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="col-md-12 text-center mt-auto bg-kuning">
  <span class="d-block text-dark fw-bold pb-3 pt-3">@ Copyright 2023 Desa Tanjung Pinang. All Rights Reserved.</span>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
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
<!-- page script -->
<!-- Pustaka DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script type="text/javascript">
  $(document).ready(function() {
    $('#example1').DataTable({
      "lengthMenu": [
        [5, 10, 25, 50, -1],
        [5, 10, 25, 50, "All"]
      ],
      "pagingType": "simple_numbers",
      "paginationType": "simple"
    });
  });
</script>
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
  });
</script>
</body>

</html>