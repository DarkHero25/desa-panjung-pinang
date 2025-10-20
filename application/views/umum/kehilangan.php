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
    <title>Surat Keterangani Kehilangan</title>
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
            <h3 class="text-center" style="text-decoration: underline; ">SURAT KETERANGAN KEHILANGAN</h3>
            <p class="text-center" style="margin-top: -20px;">Nomor : <?= isset($data_pemohon['no_surat']) ? $data_pemohon['no_surat'] : '___________' ?></p>
            <p style="margin-left: 25px;">Yang bertanda tangan dibawah ini Kepala Desa Tanjung Pinang Kecamatan Muara </p>
            </p> Samu Kabupaten Paser Propinsi Kalimantan Timur, menerangkan dengan sesungguhnya bahwa :</p>
            <p class="field" style="padding-top:30px;">Nama <span style="margin-left: 150px;">:</span> <?php echo $data_pemohon['nama']; ?></p>
            <p class="field">Nomor WA<span style="margin-left: 120px;">:</span> <?php echo $data_pemohon['nomor_wa']; ?></p>
            <p class="field">Tempat, Tanggal Lahir<span style="margin-left: 36px;">:</span> <?php echo $data_pemohon['tempat_lahir']; ?>, <?php echo date('d-m-Y', strtotime($data_pemohon['tanggal_lahir'])); ?></p>
            <p class="field">Umur<span style="margin-left: 158px;">:</span> <?php echo $data_pemohon['umur']; ?></p>
            <p class="field">Jenis Kelamin<span style="margin-left: 98px;">:</span> <?php echo $data_pemohon['jk']; ?></p>
            <p class="field">RW<span style="margin-left: 172px;">:</span> <?php echo $data_pemohon['rw']; ?></p>
            <p class="field">RT<span style="margin-left: 178px;">:</span> <?php echo $data_pemohon['rt']; ?></p>
            <p class="field">Tempat Kehilangan<span style="margin-left: 61px;">:</span> <?php echo $data_pemohon['tempat_kehilangan']; ?></p>
            <p class="field">tanggal Kehilangan<span style="margin-left: 63px;">:</span> <?php echo $data_pemohon['tanggal_kehilangan']; ?></p>
            <p class="field">Keterangan<span style="margin-left: 117px;">:</span> <?php echo $data_pemohon['keterangan']; ?></p>
            <p style="margin-top:20px;margin-left: 25px;">Nama tersebut diatas telah kehilangan <?php echo $data_pemohon['keterangan']; ?> Terjadi pada <?php echo $data_pemohon['tanggal_kehilangan']; ?> di daerah <?php echo $data_pemohon['tempat_kehilangan']; ?> </p>
            
            <p style=" margin-top:10px;margin-left: 25px;">Demikian Surat Keterangan Kehilangan ini kami buat dengan sebenar-benarnya untuk</p>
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