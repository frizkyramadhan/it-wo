<!doctype html>
<html lang="en" class="h-100">

<head>
  <title>Form BAST User ID & Password #<?php echo $baid_detail->no_baid; ?></title>
  <!-- Bootstrap core CSS -->
  <link href="<?php echo base_url(); ?>assets/css/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }
  </style>
  <!-- Custom styles for this template -->
  <link href="<?php echo base_url(); ?>assets/css/sticky-footer.css" rel="stylesheet">
</head>
<?php
$date = $baid_detail->date_baid;
$tahun = substr($date, 0, 4);
$bulan = substr($date, 5, 2);
if ($bulan == "01") $bulan = "Januari";
else if ($bulan == "02") $bulan = "Februari";
else if ($bulan == "03") $bulan = "Maret";
else if ($bulan == "04") $bulan = "April";
else if ($bulan == "05") $bulan = "Mei";
else if ($bulan == "06") $bulan = "Juni";
else if ($bulan == "07") $bulan = "Juli";
else if ($bulan == "08") $bulan = "Agustus";
else if ($bulan == "09") $bulan = "September";
else if ($bulan == "10") $bulan = "Oktober";
else if ($bulan == "11") $bulan = "November";
else if ($bulan == "12") $bulan = "Desember";

$tanggal = substr($date, 8, 2);

$namahari = date('l', strtotime($date));
if ($namahari == "Sunday") $namahari = "Minggu";
else if ($namahari == "Monday") $namahari = "Senin";
else if ($namahari == "Tuesday") $namahari = "Selasa";
else if ($namahari == "Wednesday") $namahari = "Rabu";
else if ($namahari == "Thursday") $namahari = "Kamis";
else if ($namahari == "Friday") $namahari = "Jumat";
else if ($namahari == "Saturday") $namahari = "Sabtu";
?>

<body class="d-flex flex-column h-100">
  <main class="flex-shrink-0">
    <div class="container">
      <table width="100%" class="table table-sm table-bordered border-dark" cellpadding="0px">
        <tr>
          <td width="50%">
            <div align="center"><img src="<?php echo base_url(); ?>assets/images/logo3.png" width="215" height="50" /></div>
          </td>
          <td width="50%">
            <p align="center" class="fw-bold">BERITA ACARA SERAH TERIMA<br> USERID &amp; PASSWORD</p>
          </td>
          <!-- </tr>
        <tr>
        </tr>
        <tr>
        </tr>
        <tr>
        </tr> -->
        <tr>
          <td>Register Number</td>
          <td class="fw-bold"><?php echo $baid_detail->no_baid; ?></td>
        </tr>
        <tr>
          <td>Work Order Number</td>
          <td class="fw-bold"><?php echo $baid_detail->no_wo; ?></td>
        </tr>
        <tr class="table-active text-center">
          <td width="50%">
            <div>Date</div>
          </td>
          <td>
            <div>Place</div>
          </td>
        </tr>
        <tr>
          <td>
            <div align="center" class="fw-bold"><?php echo $baid_detail->date_baid; ?> </div>
          </td>
          <td>
            <div align="center" class="fw-bold">HO</div>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <div align="center">
              Pada hari <?php echo $namahari; ?>, Tanggal <?php echo $tanggal; ?> <?php echo $bulan; ?> <?php echo $tahun; ?>, Yang bertanda tangan di bawah ini:</div>
          </td>
        </tr>
        <tr>
          <td><span>Name</span></td>
          <td><span><?php echo $it_detail['nama']; ?></span></td>
        </tr>
        <tr>
          <td><span>NIK</span></td>
          <td><span><?php echo $it_detail['nik']; ?></span></td>
        </tr>
        <tr>
          <td><span>Department / Division</span></td>
          <td><span><?php echo $it_detail['nama_dept']; ?></span></td>
        </tr>
        <tr>
          <td><span>Position</span></td>
          <td><span><?php echo $it_detail['nama_jabatan']; ?></span></td>
        </tr>
        <tr>
          <td colspan="2">
            <div align="center">dengan ini menyerahkan User ID kepada:</div>
          </td>
        </tr>
        <tr>
          <td>Name</td>
          <td><?php echo $baid_detail->name; ?></td>
        </tr>
        <tr>
          <td>NIK</td>
          <td><?php echo $baid_detail->nik; ?></td>
        </tr>
        <tr>
          <td>Department / Division</td>
          <td><?php echo $baid_detail->nama_dept; ?></td>
        </tr>
        <tr>
          <td>Position</td>
          <td><?php echo $baid_detail->nama_jabatan; ?></td>
        </tr>
        <tr>
          <td>Project</td>
          <td><?php echo $baid_detail->kode_project; ?></td>
        </tr>
        <tr>
          <td>Contact Person</td>
          <td><?php echo $baid_detail->cp; ?></td>
        </tr>
        <tr>
          <td colspan="2" class="table-active fw-bold">Detail User ID</td>
        </tr>
        <tr>
          <td>
            <div align="center">User ID</div>
          </td>
          <td>
            <div align="center">Password</div>
          </td>
        </tr>
        <tr>
          <td>
            <div align="center" class="fw-bold"><?php echo $baid_detail->userid; ?></div>
          </td>
          <td>
            <div align="center" class="fw-bold">#####</div>
          </td>
        </tr>
        <tr>
          <td colspan="2" class="table-active fw-bold">Dengan kebijakan sebagai berikut</td>
        </tr>
        <tr>
          <td colspan="2">a. User ID hanya dibuat untuk urusan pekerjaan yang berhubungan dengan perusahaan, bukan untuk kepentingan pribadi</td>
        </tr>
        <tr>
          <td colspan="2">b. User bertanggung jawab untuk menjaga kerahasiaan User ID dan Password</td>
        </tr>
        <tr>
          <td colspan="2">c. Username dan Password masing-masing karyawan tidak diperkenankan untuk diberitahukan kepada siapapun yang tidak berkepentingan, kecuali untuk keadaan penting dan mendapat ijin dari pejabat terkait</td>
        </tr>
        <tr>
          <td colspan="2">d. Pelanggaran terhadap kebijakan ini dapat mengakibatkan ditariknya seluruh fasilitas dan service IT yang di pakai oleh user</td>
        </tr>
        <tr class="table-active fw-bold">
          <td>
            <div align="center">Technician Signature</div>
          </td>
          <td>
            <div align="center">User Signature</div>
          </td>
        </tr>
        <tr>
          <td height="120">
            <div align="center"></div>
          </td>
          <td>
            <div align="center"></div>
          </td>
        </tr>
        <tr>
          <td>
            <div align="center"><?php echo $it_detail['nama']; ?></div>
          </td>
          <td>
            <div align="center"><?php echo $baid_detail->name; ?></div>
          </td>
        </tr>
        <tr>
          <td colspan="2" class="table-active">&nbsp;</td>
        </tr>
      </table>
    </div>
  </main>

  <footer class="footer mt-auto py-3 bg-white">
    <div class="container">
      <table class="text-muted" width=100%>
        <tr>
          <td width=30% class="text-start">ARKA/ITY/IV/01.01</td>
          <td width=30% class="text-center">Rev. 1</td>
          <td width=30% class="text-end">Page 1/1</td>
        </tr>
      </table>
    </div>
  </footer>
</body>

</html>