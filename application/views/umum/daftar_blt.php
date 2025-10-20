<!-- Main content -->
<?php
$id_tahun = isset($_GET['id_tahun']) ? $_GET['id_tahun'] : null;
if (isset($id_tahun) && $id_tahun) {
  // Fetch the year based on the selected id_tahun
  $tahun_data = $this->M_umum->get_where_row('tahun', 'id', $id_tahun);
  if ($tahun_data) {
    $tgl_mulai = $tahun_data->tgl_mulai;
    $tgl_batas = $tahun_data->tgl_batas;
    $tahun_label = $tahun_data->tahun;
  } else {
    $tahun_label = '2024'; // Default year if not found
  }
}
?>
<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">

      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12">
            <?php if (isset($id_tahun) && $id_tahun): ?>
              <?php
              function formatTanggalIndonesia($tanggal)
              {
                $bulan = [
                  1 => 'Januari',
                  'Februari',
                  'Maret',
                  'April',
                  'Mei',
                  'Juni',
                  'Juli',
                  'Agustus',
                  'September',
                  'Oktober',
                  'November',
                  'Desember'
                ];

                $tanggal = strtotime($tanggal);
                $hari = date('d', $tanggal);
                $bulanIndo = $bulan[(int)date('m', $tanggal)];
                $tahun = date('Y', $tanggal);

                return $hari . ' ' . $bulanIndo . ' ' . $tahun;
              }

              // Contoh penggunaan
              ?>

              <h4 class="mt-5 fw-bold">
                Penerima Bantuan Tahun <?= htmlspecialchars($tahun_label) ?>
              </h4>
              <span>Pendaftaran
                ( <?= formatTanggalIndonesia($tgl_mulai) ?> - <?= formatTanggalIndonesia($tgl_batas) ?> )</span>

            <?php else: ?>
              <h4 class="mt-5 fw-bold">Penerima Bantuan</h4>
            <?php endif; ?>
          </div>

          <div class="col-md-12 mt-4 mb-2">
            <!-- Container for horizontal alignment -->
            <div class="d-flex justify-content-between align-items-center">
              <div class="d-flex justify-content-between align-items-center">
                <!-- Daftar BLT Button -->
                <button class="btn text-light d-flex align-items-center me-2" style="background-color: #4D71CF;">
                  <img src="<?php echo base_url('assets/image/people.png') ?>" class="user-image me-2" width="22px" alt="People Icon">
                  Daftar BLT
                </button>


                <!-- Conditional Button for Admin or Sekdes -->
                <?php
                $level = $this->session->userdata('level');
                if ($level == 'Admin' || $level == 'Sekdes') : ?>
                  <?php if (isset($id_tahun) && $id_tahun): ?>
                    <a href="<?php echo base_url('umum/daftar_blt_tahun/' . $id_tahun) ?>" class="btn btn-success text-light text-large ms-2" id="daftar-blt"
                      onclick="return checkDate(event, '<?php echo isset($tgl_mulai) ? $tgl_mulai : ''; ?>', '<?php echo isset($tgl_batas) ? $tgl_batas : ''; ?>');">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z" />
                      </svg> Tambah BLT <?= htmlspecialchars($tahun_label) ?>
                    </a>
                  <?php endif; ?>
                <?php elseif ($level == 'Masyarakat'): ?>
                  <?php if (isset($id_tahun) && $id_tahun):
                    $userId = $this->session->userdata('id');
                    $masyarakat = $this->M_umum->get_by_id('masyarakat', 'id', $userId);
                    $isRegistered = false; // Flag to check registration status
                  ?>
                    <!-- Check if 'nik' exists in $data['bantuan'] -->
                    <?php foreach ($bantuan as $btn) : ?>
                      <?php if ($btn->nik == $masyarakat['nik']): ?>
                        <?php $isRegistered = true;
                        break; ?>
                      <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if (!$isRegistered && $masyarakat['penilaian'] != null): ?>
                      <div class="btn btn-success text-light text-large ms-2">
                        Sudah Terdaftar
                      </div>
                    <?php elseif ($masyarakat['penilaian'] == null) : ?>
                      <a href="<?php echo base_url('umum/penilaian/') . $masyarakat['nik'] . '/' . $id_tahun; ?>" class="text-decoration-none">
                        <div class="btn btn-success text-light text-large ms-2">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journal-plus" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 5.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 .5-.5" />
                            <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2" />
                            <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z" />
                          </svg>
                          Isi Penilaian
                        </div>
                      </a>
                    <?php else : ?>

                      <form action="<?php echo base_url('umum/tambah_blt_tahun/' . $id_tahun) ?>" method="POST" id="bltForm">
                        <input type="hidden" name="id[]" value="<?= $masyarakat['nik'] ?>">
                        <button type="submit" class="btn btn-success text-light text-large ms-2">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z" />
                          </svg>
                          Daftar BLT <?= htmlspecialchars($tahun_label) ?>
                        </button>
                      </form>
                    <?php endif; ?>
                  <?php endif; ?>
                <?php endif; ?>
                <!--  -->
              </div>
              <!-- Dropdown, Tampil, and Hapus Param Section -->
              <div class="d-flex align-items-center">
                <!-- Dropdown for selecting a year -->
                <select name="tahun" id="tahunSelect" class="form-select me-2">
                  <option value="">Pilih Tahun</option>
                  <?php foreach ($datas as $data) : ?>
                    <option value="<?= $data->id ?>" <?= isset($id_tahun) && $id_tahun == $data->id ? 'selected' : '' ?>>
                      <?= $data->tahun ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <!-- Tampil Button -->
                <button id="tampilBtn" class="btn btn-primary me-2">Tampil</button>
                <!-- Hapus Param Button -->
                <button id="hapusParamBtn" class="btn btn-danger">Hapus</button>
              </div>
            </div>
          </div>
          <div class="col-md-12 pb-5">
            <div class="box " style="margin-top: 10px">
              <?php echo $this->session->flashdata('pesan'); ?>
              <div class="box-body">
                <div class="table-responsive">
                  <style>
                    .pagination>li>a {
                      background: none;
                      color: #666;
                      text-decoration: none;
                    }

                    /*  */
                    .paginate_button .active {
                      background: blue;
                    }
                  </style>
                  <table class="table table-bordered table-hover table-striped" id="example1">
                    <thead>
                      <tr>
                        <th>Rank</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Bank</th>
                        <th>No Rekening</th>
                        <th>Alamat</th>
                        <th>Score</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Kelayakan</th>

                        <?php
                        $level = $this->session->userdata('level');
                        if ($level == 'Admin' || $level == 'Sekdes') : ?>
                          <?php if (isset($id_tahun) && $id_tahun): ?>
                            <th>
                              Aksi
                            </th>
                          <?php endif; ?>
                        <?php endif; ?>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Math -->
                      <?php
                      $item_c1 = '';
                      $item_c2 = '';
                      $item_c3 = '';
                      $item_c4 = '';
                      $item_c5 = '';
                      $item_c6 = '';



                      if ($id_tahun) {
                        // If 'id_tahun' exists, fetch the specific row
                        $bantuan = $this->M_umum->tampil_data_where('bantuan', 'id', 'id_tahun', $id_tahun);
                      } else {
                        // If 'id_tahun' does not exist, fetch all records ordered by 'id'
                        $bantuan = [];
                      }

                      foreach ($bantuan as $btn) {
                        // Fetch data from 'masyarakat' table based on 'nik'
                        $masyarakat_btn = $this->db->get_where('masyarakat', array('nik' => $btn->nik))->row();

                        // Check if the query returned a valid result and if 'penilaian' is not null
                        if ($masyarakat_btn && $masyarakat_btn->penilaian !== null) {
                          $items_btn = explode(',', $masyarakat_btn->penilaian);

                          // Ensure 'penilaian' has exactly 6 numeric values
                          if (count($items_btn) == 6 && array_reduce($items_btn, function ($carry, $item) {
                            return $carry && is_numeric($item);
                          }, true)) {
                            $item_c1 .= $items_btn[0] . ',';
                            $item_c2 .= $items_btn[1] . ',';
                            $item_c3 .= $items_btn[2] . ',';
                            $item_c4 .= $items_btn[3] . ',';
                            $item_c5 .= $items_btn[4] . ',';
                            $item_c6 .= $items_btn[5] . ',';
                          }
                        }
                      }


                      // Remove the trailing commas
                      $item_c1 = rtrim($item_c1, ',');
                      $item_c2 = rtrim($item_c2, ',');
                      $item_c3 = rtrim($item_c3, ',');
                      $item_c4 = rtrim($item_c4, ',');
                      $item_c5 = rtrim($item_c5, ',');
                      $item_c6 = rtrim($item_c6, ',');

                      // Convert the comma-separated strings back to arrays
                      $item_c1_array = $item_c1 ? explode(',', $item_c1) : [];
                      $item_c2_array = $item_c2 ? explode(',', $item_c2) : [];
                      $item_c3_array = $item_c3 ? explode(',', $item_c3) : [];
                      $item_c4_array = $item_c4 ? explode(',', $item_c4) : [];
                      $item_c5_array = $item_c5 ? explode(',', $item_c5) : [];
                      $item_c6_array = $item_c6 ? explode(',', $item_c6) : [];

                      // Convert array values to integers
                      $item_c1_array = array_map('intval', $item_c1_array);
                      $item_c2_array = array_map('intval', $item_c2_array);
                      $item_c3_array = array_map('intval', $item_c3_array);
                      $item_c4_array = array_map('intval', $item_c4_array);
                      $item_c5_array = array_map('intval', $item_c5_array);
                      $item_c6_array = array_map('intval', $item_c6_array);

                      // Find the minimum value in each array
                      $min_item_c1 = !empty($item_c1_array) ? min($item_c1_array) : 1;
                      $min_item_c2 = !empty($item_c2_array) ? min($item_c2_array) : 1;
                      $min_item_c3 = !empty($item_c3_array) ? min($item_c3_array) : 1;
                      $max_item_c4 = !empty($item_c4_array) ? max($item_c4_array) : 1;
                      $max_item_c5 = !empty($item_c5_array) ? max($item_c5_array) : 1;
                      $min_item_c6 = !empty($item_c6_array) ? min($item_c6_array) : 1;

                      // Array to store rows and their corresponding $v values
                      $rows = [];

                      $c1 = 0.25;
                      $c2 = 0.2;
                      $c3 = 0.2;
                      $c4 = 0.1;
                      $c5 = 0.1;
                      $c6 = 0.15;

                      foreach ($bantuan as $b) {
                        // Fetch data from 'masyarakat' table based on 'nik'
                        $masyarakat = $this->db->get_where('masyarakat', array('nik' => $b->nik))->row();

                        // Check if 'masyarakat' exists and if 'penilaian' is not null
                        if ($masyarakat && $masyarakat->penilaian !== null) {
                          $items = explode(',', $masyarakat->penilaian);

                          // Ensure 'penilaian' has exactly 6 numeric values
                          if (count($items) == 6 && array_reduce($items, function ($carry, $item) {
                            return $carry && is_numeric($item);
                          }, true)) {
                            $total_point = array_sum($items);
                            // Calculate results
                            $result_c1 = $min_item_c1 / $items[0];
                            $result_c2 = $min_item_c2 / $items[1];
                            $result_c3 = $min_item_c3 / $items[2];
                            $result_c4 =  $items[3] / $max_item_c4;
                            $result_c5 = $items[4] / $max_item_c5;
                            $result_c6 = $min_item_c6 / $items[5];

                            // Calculate $v
                            $v = ($result_c1 * $c1) + ($result_c2 * $c2) + ($result_c3 * $c3) + ($result_c4 * $c4) + ($result_c5 * $c5) + ($result_c6 * $c6);
                            $v = round($v, 3); // Round to 3 decimal places
                          } else {
                            $v = null; // Set $v to null if penilaian is not valid
                          }

                          // Store the row data and $v value
                          $rows[] = [
                            'id' => $b->id,
                            'no' => $b->id_pengaju,
                            'nama' => $b->nama,
                            'nik' => $b->nik,
                            'no_rekening' => $b->no_rekening,
                            'bank' => $b->bank,
                            'alamat' => $masyarakat->alamat,
                            'v' => $v,
                            'id_tahun' => $b->id_tahun,
                            'status' => $b->status,
                            'kelayakan' => $b->kelayakan,
                          ];
                        }
                      }
                      // Remove rows where $v is null
                      // $rows = array_filter($rows, function ($row) {
                      //   return $row['v'] !== null;
                      // });

                      // Sort the rows by 'v' in descending order
                      usort($rows, function ($a, $b) {
                        return $b['v'] <=> $a['v'];
                      });
                      ?>
                      <!-- Generate the table rows based on sorted data -->
                      <?php
                      $no = 1;
                      foreach ($rows as $row) :


                        $tahun = $this->M_umum->get_where_row('tahun', 'id', $row['id_tahun']);
                        $tahun_colom = $tahun ? $tahun->tahun : '-';
                      ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $row['nama']; ?></td>
                          <td><?= $row['nik']; ?></td>
                          <td><?= $row['bank']; ?></td>
                          <td><?= $row['no_rekening']; ?></td>
                          <td><?= $row['alamat']; ?></td>
                          <td><?= $row['v']; ?></td>
                          <td><?= $tahun_colom; ?></td>
                          <td>
                            <?php if ($row['status'] == "Terseleksi") : ?>
                              <?php
                              $level = $this->session->userdata('level');
                              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                                <a href="<?php echo base_url('penilaian/form_edit/') . $row['nik'] . '?type=edit'; ?>" class="text-decoration-none">
                                  <div class="text-light text-center" style="background-color: #7A7A7A;">
                                    <?= $row['status']; ?>
                                  </div>
                                </a>
                              <?php else : ?>
                                <div class="text-light text-center" style="background-color: #7A7A7A;">
                                  <?= $row['status']; ?>
                                </div>
                              <?php endif; ?>
                            <?php else : ?>
                              <?php
                              $level = $this->session->userdata('level');
                              if ($level == 'Admin' || $level == 'Sekdes') : ?>
                                <a href="<?php echo base_url('umum/penilaian/') . $row['nik']; ?>" class="text-decoration-none">
                                  <div class="text-light text-center" style="background-color: #19E753;">
                                    <?= $row['status']; ?>
                                  </div>
                                </a>
                              <?php else : ?>
                                <div class="text-light text-center" style="background-color: #19E753;">
                                  <?= $row['status']; ?>
                                </div>
                              <?php endif; ?>
                            <?php endif; ?>
                          </td>
                          <td class="text-center">
                            <?php
                            $status = $row['kelayakan'];
                            $badgeClass = '';

                            // Determine the badge class based on the status
                            if ($status === 'Proses') {
                              $badgeClass = 'badge bg-warning';
                            } elseif ($status === 'Lolos') {
                              $badgeClass = 'badge bg-success';
                            } elseif ($status === 'Tidak Lolos') {
                              $badgeClass = 'badge bg-danger'; // Use bg-danger for "Tidak Lolos" instead of warning for better visibility
                            }
                            ?>

                            <span class="<?= $badgeClass; ?>"><?= $status; ?></span>
                          </td>

                          <?php
                          $level = $this->session->userdata('level');
                          if ($level == 'Admin' || $level == 'Sekdes') : ?>
                            <?php if (isset($id_tahun) && $id_tahun): ?>
                              <td class="text-center">
                                <!--  -->
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#konfirmasiModal<?= $row['id'] ?>">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="green" class="bi bi-ui-checks-grid" viewBox="0 0 16 16">
                                    <path d="M2 10h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1m9-9h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1m0 9a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zm0-10a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM2 9a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2zm7 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2zM0 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.354.854a.5.5 0 1 0-.708-.708L3 3.793l-.646-.647a.5.5 0 1 0-.708.708l1 1a.5.5 0 0 0 .708 0z" />
                                  </svg>
                                </a>
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#deleteModal_<?= $row['id']; ?>">
                                  <img src="<?php echo base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="22px">
                                </a>
                                <!--  -->
                              </td>

                              <!-- Modal -->
                              <div class="modal fade" id="deleteModal_<?= $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel_<?= $row['id']; ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="deleteModalLabel_<?= $row['id']; ?>">Konfirmasi</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                      Kamu yakin hapus "<?= $row['nama']; ?>" ?
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                      <a href="<?php echo base_url('umum/hapus_bantuan_tahun/') . $row['id'] . '/' . $id_tahun . '/' . $row['nik']; ?>" class="btn btn-danger">
                                        Hapus
                                      </a>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- Modal -->
                              <div class="modal fade" id="konfirmasiModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="konfirmasiModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="konfirmasiModalLabel<?= $row['id'] ?>">Kelayakan </h5>
                                    </div>
                                    <div class="modal-body">
                                      <form action="<?php echo base_url('umum/update_status_bantuan/') . $row['id'] . '/' . $id_tahun; ?>" method="post" class="konfirmasi-form">
                                        <div class="form-group mb-3">
                                          <label for="statusSelect<?= $row['id'] ?>">Status Kelayakan</label>
                                          <select class="form-select mt-2" aria-label="Default select example" name="kelayakan" id="statusSelect<?= $row['id'] ?>">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Proses" <?= (isset($row['kelayakan']) && $row['kelayakan'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                            <option value="Lolos" <?= (isset($row['kelayakan']) && $row['kelayakan'] == 'Lolos') ? 'selected' : ''; ?>>Lolos</option>
                                            <option value="Tidak Lolos" <?= (isset($row['kelayakan']) && $row['kelayakan'] == 'Tidak Lolos') ? 'selected' : ''; ?>>Tidak Lolos</option>
                                          </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Submit</button>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                              </div>

                            <?php endif; ?>
                          <?php endif; ?>
                        </tr>
                      <?php endforeach ?>

                    </tbody>
                  </table>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script>
  document.getElementById('tampilBtn').addEventListener('click', function() {
    // Get the selected year from the dropdown
    var selectedYear = document.getElementById('tahunSelect').value;

    if (selectedYear) {
      // Redirect with the selected year as a URL parameter
      window.location.href = window.location.origin + window.location.pathname + '?id_tahun=' + selectedYear;
    } else {
      alert('Pilih tahun terlebih dahulu!');
    }
  });

  document.getElementById('hapusParamBtn').addEventListener('click', function() {
    // Remove the `id_tahun` parameter from the URL
    var url = new URL(window.location.href);
    url.searchParams.delete('id_tahun');

    // Redirect to the URL without the parameter
    window.location.href = url.toString();
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('bltForm'); // Use the specific form's id

    form.addEventListener('submit', function(event) {
      // Prevent form submission initially
      event.preventDefault();

      // Convert PHP dates to JavaScript Date objects
      var tglMulai = new Date("<?= isset($tgl_mulai) ? $tgl_mulai : '' ?>");
      var tglBatas = new Date("<?= isset($tgl_batas) ? $tgl_batas : '' ?>");
      var today = new Date();

      // Check if the current date is before the start date or after the end date
      if (today < tglMulai) {
        Swal.fire({
          icon: 'warning',
          title: 'Belum dibuka',
          text: 'Pendaftaran belum dibuka!',
        });
      } else if (today > tglBatas) {
        Swal.fire({
          icon: 'error',
          title: 'Telah lewat batas',
          text: 'Pendaftaran sudah ditutup!',
        });
      } else {

        form.submit();

      }
    });
  });
</script>
<script>
  function checkDate(event, tglMulai, tglBatas) {
    // Prevent default link behavior
    event.preventDefault();

    // Convert PHP dates to JavaScript Date objects
    var startDate = new Date(tglMulai);
    var endDate = new Date(tglBatas);
    var today = new Date();

    // Check if the current date is before the start date or after the end date
    if (today < startDate) {
      Swal.fire({
        icon: 'warning',
        title: 'Belum dibuka',
        text: 'Pendaftaran belum dibuka!',
      });
      return false; // Prevent link following
    } else if (today > endDate) {
      Swal.fire({
        icon: 'error',
        title: 'Telah lewat batas',
        text: 'Pendaftaran sudah ditutup!',
      });
      return false; // Prevent link following
    } else {

      window.location.href = event.currentTarget.href; // Redirect to the URL

    }
  }
</script>