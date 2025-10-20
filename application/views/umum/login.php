<!-- Main content -->
<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-3 bg-gray" style="margin-top: 100px;">
      <div class="row">
        <div class="col-md-12 text-center mt-2 mb-4">
          <img src="<?php echo base_url('assets/image/logo2.png') ?>" class="user-image ms-2 " width="25%">
        </div>
        <div class="col-md-12">
          <h6 class="text-center fw-bold">Sistem Layanan Terpadu Dan <br> Program Bantuan</h6>
        </div>
        <div class="col-md-12 mt-4">
          <?php echo $this->session->flashdata('pesan'); ?>
          <div class="container">
            <?php if ($this->session->userdata('family_members')) : ?>
              <h6>Daftar Keluarga (<?= $this->session->userdata('username') ?>) :</h6>
              <div class="text-center mb-5">
                <?php
                $family_members = $this->session->userdata('family_members');
                if (!empty($family_members)) : // Check if there are family members
                  foreach ($family_members as $member) : ?>
                    <button class="btn btn-primary login-btn btn-sm mt-2 w-100"
                      data-username="<?= $member->username ?>"
                      data-password="<?= $member->password ?>">
                      Login Sebagai  <?= $member->sebagai ?> : <?= $member->nama ?>
                    </button>
                  <?php endforeach; ?>
                <?php else : // No family members found 
                ?>
                  <div class="alert alert-warning mt-3">
                    Tidak ada data keluarga yang cocok.
                  </div>
                <?php endif; ?>
                <a class="btn btn-danger login-btn btn-sm mt-5  w-100" href="<?php echo base_url('welcome/logout') ?>">Logout</a>
              </div>
              <!-- Hidden Form for Auto Login -->
              <form id="auto-login-form" action="<?php echo base_url('welcome/login') ?>" method="post" style="display:blok;">
                <input type="hidden" name="username" id="auto-username">
                <input type="hidden" name="password" id="auto-password">
                <input type="hidden" name="level" value="Masyarakat">
              </form>
              <script>
                // Add event listener to all buttons with class 'login-btn'
                document.querySelectorAll('.login-btn').forEach(function(button) {
                  button.addEventListener('click', function() {
                    // Get username and password from the button's data attributes
                    var username = this.getAttribute('data-username');
                    var password = this.getAttribute('data-password');

                    // Fill the hidden form's fields with the selected user's credentials
                    document.getElementById('auto-username').value = username;
                    document.getElementById('auto-password').value = password;

                    // Submit the form automatically
                    document.getElementById('auto-login-form').submit();
                  });
                });
              </script>
            <?php else : ?>
              <form action="<?php echo base_url('welcome/login') ?>" method="post">
                <select class="form-select mb-3" aria-label="Default select example" name="level">
                  <option selected>Login Sebagai</option>
                  <?php foreach ($level_options as $level) : ?>
                    <option value="<?= $level ?>"><?= $level ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="mb-3">
                  <input type="text" name="username" class="form-control rounded-pill" placeholder="Username">
                </div>
                <div class="mb-3">
                  <input type="text" name="password" class="form-control rounded-pill" placeholder="Password">
                </div>
                <div class="mb-3">
                  <button type="submit" class="btn btn-primary rounded-pill w-100">Login</button>
                </div>
                <!-- <div class="mb-3">
                  <hr>
                </div> -->
                <!-- <div class="mb-3">
                  <a href="<?php echo base_url('umum/form_registrasi') ?>" class="text-decoration-none btn btn-danger rounded-pill w-100">
                    Buat Akun Masyarakat
                  </a>
                </div> -->
                <div class="mb-3">
                  <hr>
                </div>
              </form>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-12 mt-2 mb-5">
          <h6 class="text-center fw-bold">Desa Tanjung Pinang</h6>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="col-md-12 text-center mt-auto bg-kuning">
  <span class="d-block text-dark fw-bold pb-3 pt-3">@ Copyright 2023 Desa Tanjung Pinang. All Rights Reserved.</span>
</div>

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
<script>
  $(document).ready(function() {
    $('#username_modal').on('keyup', function() {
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
              $('#username_result').html('<label class="text-danger">Username Sudah Ada</label>');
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
        $('#username_result').html('<label class="text-danger">Username harus memiliki minimal 3 karakter</label>'); // Menampilkan peringatan jika kurang dari 3 karakter
      }
    });
  });
</script>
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

</body>

</html>