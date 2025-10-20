<?php
// Array nama bulan dalam bahasa Indonesia
$nama_bulan = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);

// Mendapatkan tanggal dan bulan saat ini
$tanggal_sekarang = date('j');
$bulan_sekarang = date('m'); // n untuk mendapatkan bulan dalam angka (1-12)
$tahun_sekarang = date('Y');

// Calculate the expiry month, ensuring it wraps around
$masa_berlaku = (date('m') + 6) % 12;
if ($masa_berlaku == 0) {
    $masa_berlaku = 12; // Wrap to December if the month is 0
}

// Konversi bulan menjadi nama bulan dalam bahasa Indonesia
$bulan_indo = $nama_bulan[$bulan_sekarang];
$bulan_berlaku = $nama_bulan[$masa_berlaku];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Domisili</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 95%;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            /* Menengahkan secara vertikal */
            justify-content: center;
            /* Menengahkan secara horizontal */
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header img {
            width: 120px;
            height: auto;
            margin-right: 20px;
        }

        .header>div {
            text-align: center;
            /* Menengahkan teks di dalam div */
        }

        .header h1,
        .header h2,
        h5,
        .header p {
            margin: 0;
            padding: 0;
        }

        .content {
            /* text-align: justify; */
            margin-top: 20px;

        }

        .content p {
            margin: 5px 0;
        }

        .content .field {
            margin-left: 40px;
        }

        .signature {
            text-align: right;
            margin-top: 50px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div style="float: left;">

                <img src="<?php echo base_url('assets/image/logo_surat.jpg'); ?>" alt="Logo">
            </div>
            <div style="float: left;">
                <h2>PEMERINTAH KABUPATEN PASER</h2>
                <h2>KECAMATAN MUARA SAMU</h2>
                <h2 style="margin-top: 5px;">KANTOR DESA TANJUNG PINANG</h2>
                <h5 sty>Jl. Lintas Provinsi Rt 001 Desa Tanjung Pinang KodePos 76250</h5>
                <h4 style="margin-top: 10px; ">TANJUNG PINANG</h4>
            </div>
        </div> 
        <hr style="margin-top: 150px; border-width: 2px;">

        <hr style="margin-top: -5px;">
        <div class="content" style="margin-top: -10px;">
            <h3 class="text-center" style="text-decoration: underline; ">SURAT KETERANGAN DOMISILI</h3>
            <p class="text-center" style="margin-top: -20px;">Nomor : <?= isset($data_pemohon['no_surat']) ? $data_pemohon['no_surat'] : '___________' ?></p>
            <p style="margin-left: 25px;">Yang bertanda tangan dibawah ini Kepala Desa Tanjung Pinang Kecamatan Muara </p>
            </p> Samu Kabupaten Paser Propinsi Kalimantan Timur, menerangkan dengan sesungguhnya bahwa :</p>
            <p class="field" style="padding-top:30px;">Nama <span style="margin-left: 150px;">:</span> <?php echo $data_pemohon['nama']; ?></p>
            <p class="field">Nomor WA<span style="margin-left: 120px;">:</span> <?php echo $data_pemohon['wa']; ?></p>
            <p class="field">Tempat, Tanggal Lahir<span style="margin-left: 36px;">:</span> <?php echo $data_pemohon['tempat_lahir']; ?>, <?php echo date('d-m-Y', strtotime($data_pemohon['tanggal_lahir'])); ?></p>
            <p class="field">NIK<span style="margin-left: 171px;">:</span> <?php echo $data_pemohon['nik']; ?></p>
            <p class="field">Agama<span style="margin-left: 148px;">:</span> <?php echo $data_pemohon['agama']; ?></p>
            <p class="field">Jenis Kelamin<span style="margin-left: 100px;">:</span> <?php echo $data_pemohon['jk']; ?></p>
            <p class="field">Pekerjaan<span style="margin-left: 129px;">:</span> <?php echo $data_pemohon['pekerjaan']; ?></p>
            <p class="field">Alamat<span style="margin-left: 151px;">:</span> <?php echo $data_pemohon['alamat']; ?></p>
            <p class="field">Masa Berlaku<span style="margin-left: 103px;">:</span> <?= $tanggal_sekarang . ' ' . $bulan_berlaku . ' ' . $tahun_sekarang; ?></p>
            <p class="field" style="padding-bottom:20px;">Adalah benar berdomisili di Rt 001 Desa Tanjung Pinang Kec. Muara Samu Kab. Paser Kalimantan Timur.</p>
            <p style="margin-left: 25px;">Demikian Surat Keterangan Domisili ini kami buat dengan sebenar-benarnya untuk</p>
            </p> diketahui dan dapat dipergunakan sebagaimana mestinya.</p>
        </div>
        <div class="signature">

            <p>Tanjung Pinang, <?= $tanggal_sekarang . ' ' . $bulan_indo . ' ' . $tahun_sekarang; ?></p>
            <p style="margin-right: 65px;">Kepala Desa</p>
            <br><br><br>
            <p style="margin-right: 60px;">RUDI KARNO</p>
        </div>
    </div>
</body>

</html>