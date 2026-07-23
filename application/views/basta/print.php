<!doctype html>
<html lang="en" class="h-100">

<head>
  <title>Form Berita Acara Serah Terima Aplikasi #<?php echo $basta->no_basta; ?></title>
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

<body class="d-flex flex-column h-100">

  <!-- Begin page content -->
  <main class="flex-shrink-0">
    <div class="container">
      <table width="100%" cellspacing="0" class="mb-3">
        <tr>
          <td>
            <div><img src="<?php echo base_url(); ?>assets/images/logo3.png" width="225" height="55" /></div>
          </td>
        </tr>
      </table>
      <table width="100%" cellspacing="0" class="mb-5">
        <tr>
          <td>
            <div class="text-center"><b>BERITA ACARA SERAH TERIMA APLIKASI</b></div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="text-center"><b>No : <?php echo $basta->no_basta; ?></b></div>
          </td>
        </tr>
      </table>
      <table width="100%" cellpadding="3px">
        <tr>
          <td colspan="4">Berdasarkan IT Work Order (IT WO) No <b><?php echo $wo->no_wo; ?></b>, tanggal <b><?php echo $wo->date ?></b></td>
        </tr>
        <tr>
          <td colspan="4">Yang bertandatangan di bawah ini:</td>
        </tr>
        <tr>
          <td width="60">&nbsp;</td>
          <td width="92">Nama</td>
          <td width="14">:</td>
          <td width="826"><?php echo $basta->nama ?></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>NIK</td>
          <td>:</td>
          <td><?php echo $basta->nik ?></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>Jabatan</td>
          <td>:</td>
          <td><?php echo $basta->nama_jabatan ?></td>
        </tr>
        <tr>
          <td colspan="4">Dengan ini menyerahkan aplikasi kepada:</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>Nama</td>
          <td>:</td>
          <td><?php echo $wo->name ?></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>NIK</td>
          <td>:</td>
          <td><?php echo $wo->nik ?></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>Jabatan</td>
          <td>:</td>
          <td><?php echo $wo->nama_jabatan ?></td>
        </tr>
        <tr>
          <td colspan="4">Dengan rincian sebagai berikut:</td>
        </tr>
      </table>

      <table width="100%" cellpadding="3px" class="table-bordered text-center mb-3 p-5">
        <tr>
          <th width="30%">Nama Aplikasi</th>
          <th width="70%">Rincian Aplikasi</th>
        </tr>
        <tr>
          <td>
            <div><?php echo $basta->nama_aplikasi; ?></div>
          </td>
          <td>
            <div><?php echo $basta->rincian_aplikasi; ?></div>
          </td>
        </tr>
      </table>

      <table width="100%" cellpadding="3px">
        <tr>
          <td>
            <div>Aplikasi tersebut diserahkan untuk kemudian digunakan dengan diberikan penjelasan dan training mengenai cara menggunakan aplikasi tersebut. Segala bentuk perubahan atau pengembangan yang berkaitan dengan aplikasi tersebut, harus melalui departemen IT.</div>
          </td>
        </tr>
        <tr>
          <td>Demikian berita acara serah terima aplikasi ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</td>
        </tr>
      </table>
      <br><br>
      <table width="100%" cellspacing="0" class="sign">
        <tr>
          <td width="274">
            <div class="text-center">
              <p>&nbsp;</p>
              <p>Yang Menyerahkan
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                (<?php echo $basta->nama; ?>)
              </p>
            </div>
          </td>
          <td>
          </td>
          <td width="267">
            <div class="text-center">
              <p>Balikpapan, <?php echo $basta->tgl_basta ?></p>
              <p>Yang Menerima
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                (<?php echo $wo->name; ?>)
              </p>
            </div>
          </td>
        </tr>
      </table>
    </div>
  </main>

  <footer class="footer mt-auto py-3 bg-white">
    <div class="container">
      <table class="text-muted" width=100%>
        <tr>
          <td width=30% class="text-start">ARKA/ITY/IV/02.03</td>
          <td width=30% class="text-center">Rev. 0</td>
          <td width=30% class="text-end">Page 1/1</td>
        </tr>
      </table>
    </div>
  </footer>



</body>

</html>