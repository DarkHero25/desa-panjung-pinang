<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Home</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url('assets/') ?>plugins/datatables/dataTables.bootstrap.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url('assets/') ?>dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url('assets/') ?>dist/css/skins/_all-skins.min.css">
  <!-- Pace style -->
  <link rel="stylesheet" href="<?php echo base_url('assets/') ?>plugins/pace/pace.min.css">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/css/select2.min.css" rel="stylesheet" />
  <!-- Link to Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Indie+Flower&display=swap" rel="stylesheet">
  <!-- Include jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Tambahkan tautan ke file CSS Select2 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

  <!-- Tambahkan tautan ke file JavaScript Select2 -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


  <!-- Include DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

  <!-- Include DataTables JS -->
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

  <!-- Include DataTables Buttons CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
  <!-- SweetAlert CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@12.11.5/dist/sweetalert2.min.css" rel="stylesheet">
  <!-- Include DataTables Buttons JS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>
  <style>
    .bg-kuning {
      background-color: #FFF2F2;
    }

    .color-blue {
      color: #4764FA;
    }

    .bg-blue-costum {
      background-color: #4764FA;
    }

    .bg-gray {
      background-color: #D9D9D9;
    }

    .bg-orange {
      background-color: orange;
    }

    .nav-link {
      font-size: 13px;
      color: #adb5bd;
    }

    .nav-link:hover {
      font-size: 13px;
      color: #fff;
    }

    .nav-active {
      font-size: 13px;
      color: #fff;
    }

    /* .pading-top-home {
      padding-top: 100px; */
    /* background: url('<?php echo base_url("assets/image/bg-desa.png"); ?>') no-repeat center center;
      background-size: cover; */
    /* min-height: 100vh;
      min-width: 101%; */
    /* } */

    .bg-line {
      background: url('<?php echo base_url("assets/image/line.png"); ?>') no-repeat center center;
      background-size: cover;
      min-height: 100px;
      width: 51%;
    }

    .indie-flower-text {
      font-family: 'Indie Flower', cursive;
      font-size: 55px;
    }

    .indie-flower-text-home {
      font-family: 'Indie Flower', cursive;
      font-size: 55px;
      color: #fff;
    }

    .img-home {
      margin-top: 200px;
    }

    .user-image {
      transition: transform 0.3s ease;
    }

    .user-image:hover {
      transform: scale(1.1);
    }

    .pading-tm {
      padding-left: 10%;
    }

    .pading-tk {
      padding-left: 15%;
    }

    .text-home {
      font-size: 90px;
    }

    @media (max-width: 768px) {
      .bg-line {
        background: none;
        min-height: 100px;
        width: 51%;
        margin-top: 50px;
      }

      .btn-home {
        margin-bottom: 100px;
      }

      .text-home {
        font-size: 50px;
      }

      .indie-flower-text-home {
        font-family: 'Indie Flower', cursive;
        margin-left: 20px;
        font-size: 45px;
      }

      .indie-flower-text {
        font-family: 'Indie Flower', cursive;
        margin-left: 20px;
        font-size: 25px;
      }

      .img-home {
        margin-top: 10px;
      }

      .nav {
        font-size: 12px;
      }

      .pading-tm {
        padding-left: 0px;
      }

      .pading-tk {
        padding-left: 0px;
      }
    }
  </style>
</head>

<body class="hold-transition skin-yellow">
  <nav class="navbar navbar-expand-lg bg-black fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand ms-5" href="#">
        <img src="<?php echo base_url('assets/image/logo3.png') ?>" class="user-image" width="200px">
      </a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse  justify-content-end" id="navbarSupportedContent">
        <ul class="navbar-nav ">
          <li class="nav-item fw-bold ps-sm-2 d-flex align-items-center">
            <a href="<?php echo base_url('umum') ?>" class="text-decoration-none">
              <img src="<?php echo base_url('assets/image/beranda.png') ?>" class="user-image" width="30px"></a>
            <a class="nav-link <?php echo $this->uri->segment(2) == '' ? 'nav-active' : '' ?>" href="<?php echo base_url('umum') ?>">BERANDA</a>
          </li>
          <li class="nav-item fw-bold ps-sm-2 dropdown d-flex align-items-center">
            <a class="nav-link dropdown-toggle <?php echo ($this->uri->segment(2) == 'visi_misi' || $this->uri->segment(2) == 'organisasi') ? 'nav-active' : '' ?>" id="pemerintahDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              PEMERINTAH
            </a>
            <ul class="dropdown-menu" aria-labelledby="pemerintahDropdown">
              <li><a class="dropdown-item" href="<?php echo base_url('umum/visi_misi') ?>">Visi Misi</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/organisasi') ?>">Struktur Organisasi</a></li>
            </ul>
          </li>
          <li class="nav-item fw-bold ps-sm-2  dropdown d-flex align-items-center">
            <a class="nav-link dropdown-toggle <?php echo ($this->uri->segment(2) == 'karang_taruna' || $this->uri->segment(2) == 'pkk') ? 'nav-active' : '' ?>" id="lkdDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              LEMBAGA KEMASYARAKATAN DESA
            </a>
            <ul class="dropdown-menu" aria-labelledby="lkdDropdown">
              <li><a class="dropdown-item" href="<?php echo base_url('umum/karang_taruna') ?>">Karang Taruna</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/pkk') ?>">PKK</a></li>
            </ul>
          </li>
          <li class="nav-item fw-bold ps-sm-2  dropdown d-flex align-items-center">
            <a class="nav-link dropdown-toggle <?php echo ($this->uri->segment(2) == 'berita'  || $this->uri->segment(2) == 'detail' || $this->uri->segment(2) == 'panel_informasi' || $this->uri->segment(2) == 'pengumuman' || $this->uri->segment(2) == 'agenda' || $this->uri->segment(2) == 'daftar_berita' || $this->uri->segment(2) == 'daftar_pengumuman' || $this->uri->segment(2) == 'daftar_agenda' || $this->uri->segment(2) == 'galeri' || $this->uri->segment(2) == 'tentang_kami') ? 'nav-active' : '' ?>" id="lkdDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              INFORMASI
            </a>
            <ul class="dropdown-menu" aria-labelledby="lkdDropdown">
              <li><a class="dropdown-item" href="<?php echo base_url('umum/berita') ?>">Berita</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/pengumuman') ?>">Pengumuman</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/agenda') ?>">Agenda</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/galeri') ?>">Galeri</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('umum/tentang_kami') ?>">Tentang Kami</a></li>
              <?php if ($this->session->userdata('id')  && $this->session->userdata('level') == 'Admin' || $this->session->userdata('id')  && $this->session->userdata('level') == 'Sekdes') : ?>
                <li><a class="dropdown-item" href="<?php echo base_url('umum/panel_informasi') ?>">Panel Informasi</a></li>
              <?php endif; ?>
            </ul>
          </li>


          <li class="nav-item fw-bold ps-sm-2 d-flex align-items-center">
            <a class="nav-link <?php echo $this->uri->segment(2) == 'bantuan' ? 'nav-active' : '' ?>" href="<?php echo base_url('umum/bantuan') ?>">BLT</a>
          </li><?php
                $level = $this->session->userdata('level');
                if ($level == 'Kades') : ?>
            <li class="nav-item fw-bold ps-sm-2 d-flex align-items-center">
              <a class="nav-link <?php echo $this->uri->segment(2) == 'grafik_pelayanan' ? 'nav-active' : '' ?>" href="<?php echo base_url('umum/grafik_pelayanan') ?>">PELAYANAN</a>
            </li>
          <?php else : ?>
            <li class="nav-item fw-bold ps-sm-2 d-flex align-items-center">
              <a class="nav-link <?php echo $this->uri->segment(2) == 'pelayanan' ? 'nav-active' : '' ?>" href="<?php echo base_url('umum/pelayanan') ?>">PELAYANAN</a>
            </li>
          <?php endif; ?>
          <!-- Memulai PHP untuk mengecek session -->
          <?php if ($this->session->userdata('id')  && $this->session->userdata('level') != 'KK') : ?>
            <!-- Jika session 'id' ada, tampilkan ini -->
            <li class="nav-item fw-bold ps-sm-2 pe-sm-4 dropdown d-flex align-items-center">
              <a class="nav-link dropdown-toggle" id="akunDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php
                $userId = $this->session->userdata('id');
                $user = $this->db->select('foto')->get_where('user', ['id' => $userId])->row();
                if ($user && isset($user->foto)) :
                ?>
                  <img src="<?php echo base_url('assets/foto/' . $user->foto) ?>" class="user-image rounded" width="30px">
                <?php else : ?>
                  <img src="<?php echo base_url('assets/image/avatar.png') ?>" class="user-image" width="30px">
                <?php endif; ?>

                <?php echo $this->session->userdata('level'); ?>
              </a>
              <ul class="dropdown-menu" aria-labelledby="akunDropdown">
                <li><a class="dropdown-item" href="<?php echo base_url('umum/profil/' . $this->session->userdata('id') . '/' . $this->session->userdata('level')) ?>"><?php echo $this->session->userdata('username'); ?></a></li>
                <li><a class="dropdown-item" href="<?php echo base_url('welcome/logout') ?>">Logout</a></li>
              </ul>
            </li>
          <?php elseif ($this->session->userdata('level') == 'KK') : ?>
            <li class="nav-item fw-bold ps-sm-2 pe-sm-4 dropdown d-flex align-items-center">
              <a class="nav-link dropdown-toggle" id="akunDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php
                $userId = $this->session->userdata('id');
                $user = $this->db->select('foto')->get_where('masyarakat', ['id' => $userId])->row();
                if ($user && isset($user->foto)) :
                ?>
                  <img src="<?php echo base_url('assets/foto/' . $user->foto) ?>" class="user-image rounded" width="30px">
                <?php else : ?>
                  <img src="<?php echo base_url('assets/image/avatar.png') ?>" class="user-image" width="30px">
                <?php endif; ?>

                KK : <?= $this->session->userdata('username') ?>
              </a>
              <ul class="dropdown-menu" aria-labelledby="akunDropdown">
                <li><a class="dropdown-item" href="<?php echo base_url('umum/login') ?>">Login</a></li>
                <li><a class="dropdown-item" href="<?php echo base_url('welcome/logout') ?>">Logout</a></li>
              </ul>
            </li>
          <?php else : ?>
            <!-- Jika tidak ada session 'id', tampilkan opsi masuk dan daftar -->
            <li class="nav-item fw-bold ps-sm-2 pe-sm-4  dropdown d-flex align-items-center">
              <a class="nav-link dropdown-toggle <?php echo ($this->uri->segment(2) == 'login' || $this->uri->segment(2) == 'form_registrasi') ? 'nav-active' : '' ?>" id="lkdDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="<?php echo base_url('assets/image/avatar.png') ?>" class="user-image" width="30px">
              </a>
              <ul class="dropdown-menu" aria-labelledby="lkdDropdown">
                <li><a class="dropdown-item" href="<?php echo base_url('umum/login') ?>">Login</a></li>
                <!-- <li><a class="dropdown-item" href="<?php echo base_url('umum/form_registrasi') ?>">Registrasi</a></li> -->
              </ul>
            </li>
          <?php endif; ?>

        </ul>

      </div>
    </div>
  </nav>


  <?php
  $level = $this->session->userdata('level');
  $id = $this->session->userdata('id');

  if ($level == 'Masyarakat'):

    // Query untuk mendapatkan id_tahun dari tabel bantuan berdasarkan id_pengaju
    $this->db->select('id_tahun');
    $this->db->from('bantuan');
    $this->db->where('id_pengaju', $id);
    $this->db->where('id_tahun IS NOT NULL', NULL, FALSE); // Pastikan id_tahun tidak NULL
    $this->db->where('bank IS NULL', NULL, FALSE); // Pastikan bank NULL
    $this->db->where('no_rekening IS NULL', NULL, FALSE); // Pastikan no_rekening NULL
    $this->db->limit(1); // Asumsi hanya perlu satu id_tahun
    $query = $this->db->get();
    $result = $query->row();

    if ($result):
      $id_tahun = $result->id_tahun;

      // Query untuk mendapatkan tahun dari tabel tahun berdasarkan id_tahun
      $this->db->select('tahun');
      $this->db->from('tahun'); // Ganti dengan nama tabel tahun yang sesuai
      $this->db->where('id', $id_tahun);
      $tahun_query = $this->db->get();
      $tahun_data = $tahun_query->row();

      $tahun_label = isset($tahun_data->tahun) ? htmlspecialchars($tahun_data->tahun) : 'Unknown Year';
  ?>

      <!-- Modal -->
      <div class="modal fade" id="bankModal" tabindex="-1" aria-labelledby="bankModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="bankModalLabel">Anda Terdaftar Pada BLT Tahun <?= $tahun_label; ?></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_url('umum/update_bantuan/' . $id . '/' . $id_tahun); ?>" method="POST">
              <div class="modal-body">
                <div class="mb-3">
                  <label for="bankName" class="form-label">Bank</label>
                  <input type="text" class="form-control" id="bankName" name="bank" required>
                </div>
                <div class="mb-3">
                  <label for="accountNumber" class="form-label">Nomor Rekening</label>
                  <input type="text" class="form-control" id="accountNumber" name="no_rekening" required>
                </div>
                <input type="hidden" name="id_pengaju" value="<?= htmlspecialchars($id); ?>">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <script>
        // Show the modal when the page loads if needed
        $(document).ready(function() {
          $('#bankModal').modal('show');
        });
      </script>
  <?php
    endif;
  endif;
  ?>