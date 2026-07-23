<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <title>Form Berita Acara Serah Terima Aplikasi #<?php echo $basta->no_basta; ?></title>
   <!-- Bootstrap core CSS -->
   <!-- Bootstrap core CSS -->
   <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">

   <!-- Favicons -->
   <link rel="apple-touch-icon" href="/docs/5.1/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
   <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
   <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
   <link rel="manifest" href="/docs/5.1/assets/img/favicons/manifest.json">
   <link rel="mask-icon" href="/docs/5.1/assets/img/favicons/safari-pinned-tab.svg" color="#7952b3">
   <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon.ico">
   <meta name="theme-color" content="#7952b3">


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
   <style type="text/css">
      .container {
         width: auto;
         max-width: 900px;
         padding: 15px;
      }

      .kop {
         float: none;
         margin-left: auto;
         margin-right: auto;
         left: 0;
         right: 0;
         width: 1000px;
         font-size: 14px;
         --border: 2px solid black;
      }

      .no {
         float: inherit;
         margin-top: 5px;
         margin-left: auto;
         margin-right: auto;
         left: 0;
         right: 0;
         width: 1000px;
         font-size: 14px;
         color: #000000;
         font-family: 'Times New Roman', Times, serif;
         /*border: 2px solid black;*/
      }

      .emp {
         float: inherit;
         margin-top: 5px;
         margin-left: auto;
         margin-right: auto;
         left: 0;
         right: 0;
         width: 900px;
         font-size: 18px;
         text-align: justify;
         color: #000000;
         font-family: 'Times New Roman', Times, serif;
         /*border: 2px solid black;*/
      }

      .inv {
         float: inherit;
         margin-top: 5px;
         margin-left: auto;
         margin-right: auto;
         left: 0;
         right: 0;
         width: 900px;
         font-size: 18px;
         border: 1px solid black;
         border-bottom: 2px solid black;
      }

      .inv th {
         border: solid 1px #000000;
      }

      .inv td {
         border-left: solid 1px #000000;
         border-right: solid 1px #000000;
         border-bottom: solid 1px #000000;
      }

      .inv tr {
         border: none;
      }

      .inv tr:last-child {
         border-bottom: solid 2px #000000;
      }

      .sign {
         float: inherit;
         margin-top: 5px;
         margin-left: auto;
         margin-right: auto;
         left: 0;
         right: 0;
         width: 1000px;
         font-size: 14px;
         /*border: 2px solid black;*/
      }

      .style1 {
         font-family: Arial, Helvetica, sans-serif;
         font-weight: bold;
         font-size: 24px;
      }

      .style2 {
         font-family: "Times New Roman", Times, serif;
         font-size: 24px;
      }

      .style3 {
         font-family: "Times New Roman", Times, serif;
         font-size: 20px;
      }

      .style4 {
         font-family: Arial, Helvetica, sans-serif
      }
   </style>
</head>

<body class="d-flex flex-column h-100">
   <main class="flex-shrink-0">
      <div class="container">
         <table width="100%" border="0" cellspacing="0" class="kop">
            <tr>
               <td width="256" rowspan="4">
                  <div align="center"><img src="<?php echo base_url(); ?>assets/images/logo3.png" width="225" height="55" /></div>
               </td>
               <td width="521" rowspan="4">
                  <div align="center" class="style1"></div>
               </td>
            </tr>
         </table>
         <br><br>
         <table width="100%" border="0" cellspacing="0" class="no">
            <tr>
               <td class="style2">
                  <div align="center"><b>BERITA ACARA SERAH TERIMA APLIKASI</b></div>
               </td>
            </tr>
            <tr>
               <td class="style3">
                  <div align="center"><b>No : <?php echo $basta->no_basta; ?></b></div>
               </td>
            </tr>
         </table>
         <br><br>
         <table width="100%" border="0" cellspacing="15" class="emp">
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

         <table width="100%" border="0" cellspacing="0" class="inv">
            <tr>
               <th width="30%" class="style3" style="border-bottom: solid 2px black">Nama Aplikasi</th>
               <th width="70%" class="style3" style="border-bottom: solid 2px black">Rincian Aplikasi</th>
            </tr>
            <tr>
               <td class="style3">
                  <div align="center"><?php echo $basta->nama_aplikasi; ?></div>
               </td>
               <td class="style3">
                  <div align="center"><?php echo $basta->rincian_aplikasi; ?></div>
               </td>
            </tr>
         </table>

         <table width="100%" border="0" cellspacing="15" class="emp">
            <tr>
               <td>Aplikasi tersebut diserahkan untuk kemudian digunakan dengan diberikan penjelasan dan training mengenai cara menggunakan aplikasi tersebut. Segala bentuk perubahan atau pengembangan yang berkaitan dengan aplikasi tersebut, harus melalui departemen IT.</td>
            </tr>
            <tr>
               <td>Demikian berita acara serah terima aplikasi ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</td>
            </tr>
         </table>
         <br><br>
         <table width="948" border="0" cellspacing="0" class="sign">
            <tr>
               <td width="274" class="style3">
                  <div align="center">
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
               <td class="style3">
               </td>
               <td width="267" class="style3">
                  <div align="center">
                     <p align="left">Balikpapan, <?php echo $basta->tgl_basta ?></p>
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
         <table width="100%" border="0" cellspacing="15" class="emp">
            <tr>
               <td>
                  <div align="center"><i>Nb: Berita Acara Serah Terima( asli) yang telah ditanda tangani dikirim kembali Ke HO Balikpapan</i></div>
               </td>
            </tr>
         </table>
      </div>
   </main>
   <footer class="footer mt-auto py-3 bg-dark">
      <div class="container">
         <span class="text-muted">Place sticky footer content here.</span>
      </div>
   </footer>
</body>

</html>