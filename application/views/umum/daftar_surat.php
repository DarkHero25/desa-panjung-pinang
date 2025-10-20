<!-- Main content -->
<section class="content bg-light">
  <div class="row">
    <div class="col-md-12">
      <div class="container mt-5">
        <div class="row ">
          <div class="col-md-12 ">
            <h4 class=" mt-5 fw-bold">Input Data Surat <?php echo urldecode(urldecode($ket)); ?></h4>
          </div>
          <div class="container mt-4 mb-2">
            <a href="<?php echo base_url('umum/') . $url . '/' . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
              <button type="button" class="btn text-light text-large" style="background-color: #4D71CF;">
                <img src="<?php echo base_url('assets/image/right-round-xxl 1.png') ?>" class="user-image" width="22px">
                Tambah Surat <?php echo urldecode(urldecode($ket)); ?>
              </button>
            </a>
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
                  <?php echo $this->session->flashdata('pesan'); ?>
                  <table class="table table-bordered table-hover table-striped" id="example1">
                    <thead>
                      <tr>
                        <th style="width: 10%;">No</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($data as $d) :
                      ?>
                        <tr>
                          <td><?php echo $no++; ?></td>
                          <td><?php
                              if ($db == "usaha") {
                                echo $d->pemilik;
                              } else {
                                echo $d->nama;
                              }
                              ?>
                          </td>
                          <td>
                            <span class="<?php
                                          echo ($d->status == 'Acc') ? 'bg-success' : (($d->status == 'Pending') ? 'bg-warning' : (($d->status == 'Tolak') ? 'bg-danger' : ''));
                                          ?> p-2 text-light rounded">
                              <?= $d->status; ?>
                            </span>
                          </td>
                          <?php if (!empty($d->ket)): ?>
                            <td><?= $d->ket; ?></td>
                          <?php else: ?>
                            <td></td> <!-- Jika kosong, cetak td kosong -->
                          <?php endif; ?>
                          <td class="d-flex justify-content-center">
                            <?php
                            $level = $this->session->userdata('level');
                            if ($level == 'Admin' || $level == 'Sekdes') : ?>
                              <?php if ($d->status == 'Acc') : ?>
                                <!-- SVG Button to trigger modal -->
                                <a href="<?php echo site_url('umum/pdf/') . $d->id . '/' . $db; ?>" class="text-decoration-none me-2" target="_blank">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="red" class="user-image bi bi-filetype-pdf ms-2" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z" />
                                  </svg>
                                </a>
                              <?php endif; ?>
                              <!-- SVG Button to trigger modal -->
                              <a href="#" class="text-decoration-none" data-toggle="modal" data-target="#konfirmasiModal<?= $d->id ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-ui-checks-grid" viewBox="0 0 16 16">
                                  <path d="M2 10h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1m9-9h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1m0 9a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zm0-10a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM2 9a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2zm7 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2zM0 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.354.854a.5.5 0 1 0-.708-.708L3 3.793l-.646-.647a.5.5 0 1 0-.708.708l1 1a.5.5 0 0 0 .708 0z" />
                                </svg>
                              </a>

                              <!-- Modal -->
                              <div class="modal fade" id="konfirmasiModal<?= $d->id ?>" tabindex="-1" aria-labelledby="konfirmasiModalLabel<?= $d->id ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="konfirmasiModalLabel<?= $d->id ?>">Konfirmasi Surat </h5>
                                    </div>
                                    <div class="modal-body">
                                      <form id="konfirmasiForm<?= $d->id ?>" class="konfirmasi-form">
                                        <div class="form-group mb-3">
                                          <label for="statusSelect<?= $d->id ?>">Status</label>
                                          <select class="form-select" aria-label="Default select example" name="status" id="statusSelect<?= $d->id ?>">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Acc">ACC</option>
                                            <option value="Tolak">Tolak</option>
                                            <option value="Pending">Pending</option>
                                          </select>
                                        </div>

                                        <div class="form-group mb-3" id="ketInput<?= $d->id ?>" style="display: none;">
                                          <label for="ket">Keterangan</label>
                                          <textarea name="ket" class="form-control"></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Submit</button>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php endif; ?>
                            <a href="<?php echo site_url('' . $db . '/form_edit/') . $d->id . '/' . $url . '/' . $ket . '/' . $db . '?type=edit'; ?>" class="text-decoration-none">
                              <img src="<?php echo base_url('assets/image/edit.png') ?>" class="user-image ms-2" width="30px">
                            </a>
                            <a href="<?php echo site_url('' . $db . './hapus/') . $d->id . '/' . $url . '/' . $ket . '/' . $db; ?>" class="text-decoration-none">
                              <img src="<?php echo base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="30px">
                            </a>
                          </td>
                        </tr>
                        <script>
                          $(document).ready(function() {
                            $('#statusSelect<?= $d->id ?>').on('change', function() {
                              var selectedStatus = $(this).val();
                              var ketInputId = '#ketInput<?= $d->id ?>';

                              if (selectedStatus === 'Tolak') {
                                $(ketInputId).show(); // Show keterangan input
                              } else {
                                $(ketInputId).hide(); // Hide keterangan input
                              }
                            });

                            // Handle form submission
                            $('#konfirmasiForm<?= $d->id ?>').on('submit', function(e) {
                              e.preventDefault();
                              var konfirmasi = $(this).find('select[name="status"]').val();
                              var keterangan = $(this).find('textarea[name="ket"]').val();
                              var actionUrl = "<?php echo site_url($db . '/update/') . $d->id . '/' . $url . '/' . $ket . '/' . $db ?>";

                              // Validate status selection
                              if (!konfirmasi) {
                                alert("Please select a valid status.");
                                return;
                              }

                              // Prepare data for submission
                              var data = {
                                status: konfirmasi
                              };

                              // Add keterangan if the status is 'Tolak'
                              if (konfirmasi === 'Tolak') {
                                data.ket = keterangan;
                              }

                              $.ajax({
                                type: "POST",
                                url: actionUrl,
                                data: data,
                                success: function(response) {
                                  response = JSON.parse(response); // Parse the JSON response
                                  console.log("Response Data:", response); // Log the entire response for debugging

                                  if (response.success) {
                                    // console.log("Latest ID:", response.latest_id); // Debug the latest ID
                                    // console.log("No Surat Awal:", response.no_surat_awal); // Debug the original no_surat
                                    // console.log("Urutan:", response.urutan); // Debug the urutan (sequence number)
                                    // console.log("New No Surat:", response.no_surat); // Debug the new no_surat

                                    // Redirect or perform any other actions as needed
                                    window.location.href = "<?php echo site_url('umum/daftar_surat/') . $url . '/' . $ket . '/' . $db; ?>";
                                  } else {
                                    alert(response.message);
                                  }
                                },
                                error: function(xhr, status, error) {
                                  alert("An error occurred while processing your request. Please try again.");
                                }
                              });


                            });


                          });
                        </script>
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
<!-- Include jQuery and Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>