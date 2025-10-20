<!-- Main content -->
<style>
  .highlight {
    background-color: #ffc107;
    /* Bootstrap warning color */
    border-radius: 3px;
    padding: 0 2px;
    /* Add some padding for better visibility */
  }
</style>

<section class="content bg-kuning" style="min-height: 100vh; padding-top: 60px;">
  <div class="row ms-4 me-4 ">
    <!--  -->
    <div class="col-md-12">
      <div class="mt-5">
        <div class="row">
          <div class="col-md-9 ">
            <h2 class="color-blue fw-bold mb-5 ">
              Berita
            </h2>
            <div class="container">
              <!--  -->
              <?php usort($data, function ($a, $b) {
                return strtotime($b->tanggal) - strtotime($a->tanggal); // Sort by date
              });
              foreach ($data as $d) :
                $deskripsiArray = explode(' ', strip_tags($d->deskripsi)); // Split by spaces
                $shortDeskripsi = implode(' ', array_slice($deskripsiArray, 0, 40)) . (count($deskripsiArray) > 10 ? '...' : ''); // Max 10 words
              ?>
                <div class="row news-item" data-title="<?= strtolower($d->judul); ?>" data-description="<?= strtolower($shortDeskripsi); ?>">
                  <div class="col-md-4 ">
                    <a href="<?= base_url('berita/detail/' . $d->id) ?>" class="text-decoration-none">
                      <img class="text-center p-2 w-100" src="<?= base_url('assets/berita/') . $d->gambar; ?>">
                    </a>
                  </div>
                  <div class="col-md-8 pe-4">
                    <h4 class="color-blue fw-bold news-title">
                      <a href="<?= base_url('berita/detail/' . $d->id) ?>" class="text-decoration-none color-blue fw-bold ">
                        <?= $d->judul; ?>
                      </a>
                    </h4>
                    <div class="d-flex align-items-center ">
                      <img class="p-2" src="<?= base_url('assets/image/calender.png') ?>" style="width: 30px;">
                      <small class="color-blue"><?= $d->tanggal; ?></small>
                    </div>
                    <small class="text-dark news-description"> <?= $shortDeskripsi ?>

                    </small>
                    <a href="<?= base_url('berita/detail/' . $d->id) ?>" class="text-decoration-none">
                      <img class="p-2" src="<?= base_url('assets/image/detail.png') ?>" style="width: 130px;">
                    </a>
                  </div>
                  <hr>
                </div>
              <?php endforeach; ?>
              <!--  -->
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
              <div class="col-md-12 mt-3">
                <div class="d-flex">
                  <h5 class="fw-bold">Kategori</h5>
                  <?php if ($id_kategori) : ?>
                    <a href="<?= base_url('umum/berita/'); ?>"
                      class="text-decoration-none">
                      <img src="<?= base_url('assets/image/trash.png') ?>" class="user-image ms-2" width="20px">
                    </a>
                  <?php endif; ?>
                </div>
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
                  usort($data, function ($a, $b) {
                    return strtotime($b->tanggal) - strtotime($a->tanggal); // Sort by date
                  });

                  // Get the last 5 items from the sorted $data array
                  $lastFiveData = array_slice($data, 0, 5); // Take the first 5 after sorting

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
    const searchInput = document.getElementById('searchInput').value.trim().toLowerCase(); // Trim whitespace
    const newsItems = document.querySelectorAll('.news-item');

    newsItems.forEach(item => {
      const titleElement = item.querySelector('.news-title a'); // Select the <a> within the title
      const descriptionElement = item.querySelector('.news-description');
      const title = titleElement.textContent; // Get title text
      const description = descriptionElement.textContent; // Get description text

      // Clear previous highlights
      titleElement.innerHTML = title; // Reset title to original
      descriptionElement.innerHTML = description; // Reset description to original

      // Check if the search input is empty
      if (searchInput === '') {
        item.style.display = ''; // Show all items if search input is empty
        return;
      }

      // Initialize match flag
      let isMatch = false;

      // Check if the title or description includes the search input
      if (title.toLowerCase().includes(searchInput)) {
        isMatch = true;
        titleElement.innerHTML = highlightMatches(title, searchInput); // Highlight matches in title
      }

      if (description.toLowerCase().includes(searchInput)) {
        isMatch = true;
        descriptionElement.innerHTML = highlightMatches(description, searchInput); // Highlight matches in description
      }

      // Show or hide the news item based on matches
      item.style.display = isMatch ? '' : 'none';
    });
  }

  function highlightMatches(text, searchInput) {
    const regex = new RegExp(`(${searchInput})`, 'gi'); // Create a regex to match the search input
    return text.replace(regex, '<span class="highlight">$1</span>'); // Wrap matches in a span
  }
</script>