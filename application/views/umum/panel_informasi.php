<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-12">
      <div class="container mt-5">
        <div class="row">
          <div class="col-md-3 mt-5">
            <a href="<?php echo base_url('umum/daftar_berita/'); ?>" class="text-decoration-none">
              <div class="bg-blue ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-blue m-0">Berita</h5>
                      <h4 class="m-0 mt-3"><?= $count_berita ?> Konten</h4>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="currentColor" class="bi bi-journal-richtext" viewBox="0 0 16 16">
                        <path d="M7.5 3.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0m-.861 1.542 1.33.886 1.854-1.855a.25.25 0 0 1 .289-.047L11 4.75V7a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 7v-.5s1.54-1.274 1.639-1.208M5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5" />
                        <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2" />
                        <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 mt-5">
            <a href="<?php echo base_url('umum/daftar_pengumuman/'); ?>" class="text-decoration-none">
              <div class="bg-success ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-success m-0">Pengumuman</h5>
                      <h4 class="m-0 mt-3"><?= $count_pengumuman ?> Konten</h4>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="currentColor" class="bi bi-megaphone" viewBox="0 0 16 16">
                        <path d="M13 2.5a1.5 1.5 0 0 1 3 0v11a1.5 1.5 0 0 1-3 0v-.214c-2.162-1.241-4.49-1.843-6.912-2.083l.405 2.712A1 1 0 0 1 5.51 15.1h-.548a1 1 0 0 1-.916-.599l-1.85-3.49-.202-.003A2.014 2.014 0 0 1 0 9V7a2.02 2.02 0 0 1 1.992-2.013 75 75 0 0 0 2.483-.075c3.043-.154 6.148-.849 8.525-2.199zm1 0v11a.5.5 0 0 0 1 0v-11a.5.5 0 0 0-1 0m-1 1.35c-2.344 1.205-5.209 1.842-8 2.033v4.233q.27.015.537.036c2.568.189 5.093.744 7.463 1.993zm-9 6.215v-4.13a95 95 0 0 1-1.992.052A1.02 1.02 0 0 0 1 7v2c0 .55.448 1.002 1.006 1.009A61 61 0 0 1 4 10.065m-.657.975 1.609 3.037.01.024h.548l-.002-.014-.443-2.966a68 68 0 0 0-1.722-.082z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 mt-5">
            <a href="<?php echo base_url('umum/daftar_agenda/'); ?>" class="text-decoration-none">
              <div class="bg-secondary ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-secondary m-0">Agenda</h5>
                      <h4 class="m-0 mt-3"><?= $count_agenda ?> Konten</h4>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="currentColor" class="bi bi-list-ol" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5" />
                        <path d="M1.713 11.865v-.474H2c.217 0 .363-.137.363-.317 0-.185-.158-.31-.361-.31-.223 0-.367.152-.373.31h-.59c.016-.467.373-.787.986-.787.588-.002.954.291.957.703a.595.595 0 0 1-.492.594v.033a.615.615 0 0 1 .569.631c.003.533-.502.8-1.051.8-.656 0-1-.37-1.008-.794h.582c.008.178.186.306.422.309.254 0 .424-.145.422-.35-.002-.195-.155-.348-.414-.348h-.3zm-.004-4.699h-.604v-.035c0-.408.295-.844.958-.844.583 0 .96.326.96.756 0 .389-.257.617-.476.848l-.537.572v.03h1.054V9H1.143v-.395l.957-.99c.138-.142.293-.304.293-.508 0-.18-.147-.32-.342-.32a.33.33 0 0 0-.342.338zM2.564 5h-.635V2.924h-.031l-.598.42v-.567l.629-.443h.635z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 mt-5">
            <a href="<?php echo base_url('umum/daftar_galeri/'); ?>" class="text-decoration-none">
              <div class="bg-danger ps-3">
                <div class="bg-gray p-3">
                  <div class="row d-flex align-items-center">
                    <div class="col-md-7 mt-4 mb-4 ps-4">
                      <h5 class="text-danger m-0">Galeri</h5>
                      <h4 class="m-0 mt-3">2 Konten</h4>
                    </div>
                    <div class="col-md-5 flex-end text-center">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="currentColor" class="bi bi-images" viewBox="0 0 16 16">
                        <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
                        <path d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2M14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1M2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>