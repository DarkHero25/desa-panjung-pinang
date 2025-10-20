<div class="col-md-12 pt-4 pb-2 bg-kuning">
  <div class="container">
    <a href="<?php echo base_url('umum') ?>" class="text-decoration-none btn btn-danger w-100">

      <img src="<?php echo base_url('assets/image/home-btn.png') ?>" class="user-image" width="20px">
      Kembali Ke Halaman Beranda
    </a>
  </div>
</div>
<div class="col-md-12 text-center mt-auto bg-kuning">
  <span class="d-block text-dark fw-bold pb-3 pt-3">@ Copyright 2024 Desa Tanjung Pinang. All Rights Reserved.</span>
</div>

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
<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    <?php if (!isset($type)) : ?>
      const tanggalLahirInput = document.querySelector('input[name="tanggal_lahir"]');

      // Set max attribute to prevent selecting today's date
      const today = new Date().toISOString().split('T')[0];
      tanggalLahirInput.setAttribute('max', today);

      tanggalLahirInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();

        // Remove the time part for accurate date comparison
        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);

        // Check if the selected date is today or in the future
        if (selectedDate.getTime() >= today.getTime()) {
          tanggal_lahir();
          this.value = ''; // Clear the date input
        }
      });

      function tanggal_lahir() {
        Swal.fire({
          title: "Tanggal Tidak Valid",
          text: "Tanggal lahir tidak boleh hari ini atau di masa depan. Silakan pilih tanggal lain.",
          icon: "warning",
          confirmButtonText: "OK"
        });
      }
    <?php else : ?>
      let elements = document.querySelectorAll('input, select');
      elements.forEach(function(element) {
        element.removeAttribute('disabled');
      });
    <?php endif; ?>
  });
</script>

<script>
  function showLoginAlert() {
    swal({
      title: "Anda belum login",
      text: "Silakan login terlebih dahulu ",
      type: "warning",
      confirmButtonText: "OK"
    });
  }

  function acc() {
    swal({
      title: "Surat Belum Di ACC",
      text: "Silakan  ACC terlebih dahulu ",
      type: "warning",
      confirmButtonText: "OK"
    });
  }
</script>

</body>

</html>