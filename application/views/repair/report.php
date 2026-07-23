<style type="text/css">
  <!--
  .style6 {
    font-size: 28px;
    font-weight: bold;
  }

  .style7 {
    font-size: 12px;
    font-style: italic;
    color: #FF9900;
    font-family: "Courier New", Courier, "Lucida Sans Typewriter", "Lucida Typewriter", monospace;
  }

  .style8 {
    font-family: "Courier New", Courier, "Lucida Sans Typewriter", "Lucida Typewriter", monospace;
    font-size: 18px;
  }

  .style9 {
    font-size: 10px
  }

  .style10 {
    font-size: 12px
  }

  .tengah {
    position: absolute;
    margin-left: auto;
    margin-right: auto;
    left: 0;
    right: 0;
    width: 1000px;
    font-size: 14px;
    border: 0px solid black;
  }
  -->
</style>
<!--<pre>-->
<?php //print_r($repair);
?>
<?php //print_r($trob_detail);
?>
<?php //print_r($ack_detail);
?>
<?php //print_r($user_sign);
?>
<?php //print_r($trob_sign);
?>
<!--</pre>-->
<?php
$nik = $this->session->userdata('nik');
$pengguna = $this->login_m->dataPengguna($nik); ?>
<table width="1024" border="0" class="tengah" cellspacing="0">
  <tr>
    <td width="312" class="style8">
      <div align="center"></div>
    </td>
    <td width="373" class="style8">
      <div align="center" class="style6">SURAT PERINTAH KERJA</div>
      <div align="center" class="style8">No: <?php echo $repair->no_repair ?></div>
    </td>
    <td width="309" colspan="3" class="style8"></td>
  </tr>

  <tr>
    <td colspan="1" class="style8" style="vertical-align:top; text-align:left"><strong>Vendor Detail</strong>
      <br><?php echo $repair->nama_vendor ?>
      <br><?php echo $repair->alamat ?>
      <br><?php echo $repair->telp ?>
      <br><b>Handled By</b>
      <br><?php echo $repair->nama ?>
    </td>
    <td class="style8"><strong></strong></td>
    <td class="style8" style="vertical-align:top; text-align:left"><strong>Asset Detail</strong>
      <br>Merk/Model : <?php echo $repair->item; ?>
      <br>Serial No : <?php echo $repair->sn; ?>
      <br>Ref No : <?php echo $repair->ref_no; ?>
      <br>Department : <?php echo $repair->nama_dept; ?>
      <br>Project : <?php echo $repair->kode_project; ?><br>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="48" colspan="3" class="style8">
      <div align="left">Dengan ini meminta kepada <strong><?php echo $repair->nama_vendor; ?></strong> untuk melakukan pengecekan / perbaikan asset dengan keterangan kerusakan sebagai berikut:</div>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="3" class="style8">
      <div align="center"><b>" <?php echo $repair->issue ?> "</b></div>
    </td>
  </tr>
  <tr>
    <td colspan="3" bgcolor="#FFFFFF" class="style8">&nbsp;</td>
  </tr>
  <tr>
    <td class="style8">
      <div align="center">Dibuat Oleh</div>
    </td>
    <td class="style8">
      <div align="center">Diangkut Oleh</div>
      <div align="center"></div>
    </td>
    <td class="style8">
      <div align="center">Disetujui Oleh</div>
    </td>
  </tr>
  <tr>
    <td height="100" class="style8">
      <div align="center"> </div>
    </td>
    <td class="style8">
      <div align="center"></div>
      <div align="center"></div>
    </td>
    <td class="style8">
      <div align='center'></div>
    </td>
  </tr>
  <tr>
    <td class="style8">
      <div align="center"><?php echo $pengguna->nama; ?></div>
    </td>
    <td class="style8">
      <div align="center">(....................)
      </div>
      <div align="center"></div>
    </td>
    <td class="style8">
      <div align="center">IT Section Head</div>
    </td>
  </tr>
</table>