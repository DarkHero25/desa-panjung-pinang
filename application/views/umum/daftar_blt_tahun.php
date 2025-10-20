<!-- Main content -->
<?php
if (isset($id_tahun) && $id_tahun) {
  // Fetch the year based on the selected id_tahun
  $tahun_data = $this->M_umum->get_where_row('tahun', 'id', $id_tahun);
  $tahun_label = $tahun_data ? $tahun_data->tahun : '2024'; // Default to '2024' if not found
}
?>

<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">
      <?php echo $this->session->flashdata('pesan'); ?>

      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12">
            <h4 class="mt-5 fw-bold">
              Daftar Penerima Bantuan<?= isset($id_tahun) && $id_tahun ? ' Tahun ' . htmlspecialchars($tahun_label) : '' ?>
            </h4>
          </div>
          <form action="<?php echo base_url('umum/tambah_blt_tahun/' . $id_tahun) ?>" method="POST">
            <div class="col-md-12 mt-4 mb-2">
              <!-- Container for horizontal alignment -->
              <div class="d-flex justify-content-between">
                <button class="btn text-light text-large me-2" style="background-color: #4D71CF;">
                  <img src="<?php echo base_url('assets/image/people.png') ?>" class="user-image" width="22px">
                  Daftar Nama
                </button>
                <button type="submit" class="btn text-light text-large me-2 btn-success">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy2" viewBox="0 0 16 16">
                    <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v3.5A1.5 1.5 0 0 1 11.5 6h-7A1.5 1.5 0 0 1 3 4.5V1H1.5a.5.5 0 0 0-.5.5m9.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z" />
                  </svg> Simpan BLT Tahun <?= htmlspecialchars($tahun_label) ?>
                </button>
              </div>
            </div>
            
            <div class="col-md-12 pb-5">
              <div class="box " style="margin-top: 10px">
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
                          <th class="text-center">
                            <input type="checkbox" id="selectAll" class="form-check-input me-2"> Select all
                          </th>
                          <th>Nama</th>
                          <th>NIK</th>
                          <th>Bank</th>
                          <th>No Rekening</th>
                          <th>Alamat</th>
                          <th>Score</th>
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
                              'nik' => $b->nik,
                              'no' => $b->id_pengaju,
                              'nama' => $b->nama,
                              'nik' => $b->nik,
                              'bank' => $b->bank,
                              'no_rekening' => $b->no_rekening,
                              'alamat' => $masyarakat->alamat,
                              'v' => $v,
                              'id_tahun' => $b->id_tahun,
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
                            <td class="text-center">
                              <div class="d-flex justify-content-center">
                                <div class="form-check">
                                  <input type="checkbox" class="form-check-input" name="id[]" value="<?= htmlspecialchars($row['nik']); ?>" id="check_<?= htmlspecialchars($row['nik']); ?>">
                                  <label class="form-check-label" for="check_<?= htmlspecialchars($row['nik']); ?>"></label>
                                </div>
                              </div>
                            </td>

                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['nik']; ?></td>
                            <td><?= $row['bank']; ?></td>
                            <td><?= $row['no_rekening']; ?></td>
                            <td><?= $row['alamat']; ?></td>
                            <td><?= $row['v']; ?></td>
                          </tr>
                        <?php endforeach ?>

                      </tbody>
                    </table>


                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    $('#selectAll').on('change', function() {
      // Check or uncheck all checkboxes based on the state of the "Select all" checkbox
      $('input[name="id[]"]').prop('checked', $(this).prop('checked'));
    });
  });
</script>