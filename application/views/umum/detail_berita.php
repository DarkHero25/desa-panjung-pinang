<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh; padding-top: 60px;">
  <div class="row ms-4 me-4 ">
    <!--  -->
    <div class="col-md-12">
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
              <img class="text-center p-2 w-100" src="<?= base_url('assets/berita/') . $data['gambar']; ?>">

            </div>
          </div>
          <div class="col-md-3 ">
            <div class="row">

              <div class="col-md-12">
                <div class="input-group">
                  <input type="text" id="searchInput" class="form-control" placeholder="Pencarian Berita..." onkeyup="filterNews()">
                  <span class="input-group-text bg-white border-start-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                      <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                    </svg>
                  </span>
                </div>
              </div>

              <ul id="newsList" class="list-group pt-2 pb-2">
                <?php foreach ($data_all as $d) : ?>
                  <li class="list-group-item" style="display: none;">
                    <a href="<?= base_url('berita/detail/' . $d->id) ?>" class="text-decoration-none">
                      <div class="row">
                        <div class="col-md-5">
                          <img class="text-center w-100" src="<?= base_url('assets/berita/') . $d->gambar; ?>">
                          <div class="d-flex align-items-center justify-content-center mt-1">
                            <img src="<?= base_url('assets/image/calender.png') ?>" style="width: 15px;" class="me-2">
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
              </ul>


              <div class="col-md-12 mt-3">
                <h5 class="fw-bold">Kategori</h5>
              </div>
              <?php
              // Create an associative array to count articles by category
              $kategori_count = [];
              foreach ($data_all as $berita) {
                if (isset($kategori_count[$berita->id_kategori])) {
                  $kategori_count[$berita->id_kategori]++;
                } else {
                  $kategori_count[$berita->id_kategori] = 1;
                }
              }
              ?>
              <?php foreach ($data_kategori as $d): ?>
                <div class="col-md-12 mt-3">
                  <a href="<?= base_url('umum/berita/') . $d->id ?>" class="text-decoration-none text-dark <?= ($id_kategori == $d->id) ? 'fw-bold' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16">
                      <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />
                    </svg>
                    <?= $d->kategori; ?> ( <?= isset($kategori_count[$d->id]) ? $kategori_count[$d->id] : 0; ?> )
                  </a>
                </div>
              <?php endforeach; ?>
              <hr class="mt-3 mb-3">
              <div class="col-md-12">
                <ul class="bg-light shadow list-group list-group-flush">
                  <li class="list-group-item fw-bold" style="border-top: 2px solid black;">
                    Berita Terakhir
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
                      <a href="<?= base_url('berita/detail/' . $d->id) ?>" class="text-decoration-none">
                        <div class="row">
                          <div class="col-md-5">
                            <img class="text-center w-100" src="<?= base_url('assets/berita/') . $d->gambar; ?>">
                            <div class="d-flex align-items-center justify-content-center mt-1">
                              <img src="<?= base_url('assets/image/calender.png') ?>" style="width: 15px;" class="me-2">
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
              <hr class="mt-3 mb-3">
            </div>
          </div>
          <div class="col-md-12">
            <div class="p-3">
              <h5 class="text-dark ">
                <?= $data['deskripsi']; ?>
              </h5>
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
<script>
  function filterNews() {
    const input = document.getElementById('searchInput').value.toLowerCase(); // Get the input value
    const newsList = document.getElementById('newsList');
    const items = newsList.getElementsByTagName('li'); // Get all list items

    // If the input is empty, hide all items
    if (input === "") {
      for (let i = 0; i < items.length; i++) {
        items[i].style.display = "none"; // Hide all items
      }
      return; // Exit the function
    }

    // Loop through the items
    for (let i = 0; i < items.length; i++) {
      const title = items[i].textContent || items[i].innerText; // Get the text of the item
      // Check if the title includes the input value
      if (title.toLowerCase().indexOf(input) > -1) {
        items[i].style.display = ""; // Show matching item
      } else {
        items[i].style.display = "none"; // Hide non-matching item
      }
    }
  }
</script>

