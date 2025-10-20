<!-- Main content -->

<section class="content bg-kuning" style="min-height: 100vh;">
  <div class="row d-flex justify-content-center p-0 ">
    <div class="col-md-12 mt-5">
      <div class="container mt-4">
      <h4 class="text-blue">Grafik Pengajuan Surat</h4>
      </div>
    </div>
    <div class="col-md-12 mb-5">
      <div class="container">
      <div class="card chart-container">
        <canvas id="chart"></canvas>
      </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.1/js/select2.min.js"></script>
<script src = " https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.js " > </script>
<script>
    // Data yang akan digunakan untuk chart
    const dataValues = [
        <?= $jumlah_domisili ?>,
        <?= $jumlah_kematian ?>,
        <?= $jumlah_tidak_mampu ?>,
        <?= $jumlah_rekomendasi ?>,
        <?= $jumlah_pindah_desa ?>,
        <?= $jumlah_usaha ?>,
        <?= $jumlah_kehilangan ?>
    ];

    // Mencari nilai maksimum dari data
    const maxValue = Math.max(...dataValues);

    // Menetapkan stepSize menjadi nilai maksimum + 5
    const stepSize = maxValue + 5;

    const ctx = document.getElementById("chart").getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ["Domisili", "Kematian", "Tidak Mampu", "Rekomendasi", "Pindah Desa", "Usaha", "Kehilangan"],
            datasets: [{
                label: 'Jumlah Pengajuan Minggu Ini',
                backgroundColor: 'rgba(219,52,125,255)',
                borderColor: 'rgba(219,52,125,255)',
                data: dataValues
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: stepSize
                    }
                }]
            }
        }
    });
</script>
