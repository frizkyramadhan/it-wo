<style type="text/css">
  <!--
  .style6 {
    font-size: 38px;
    font-weight: bold;
  }

  .style7 {
    font-size: 12px;
    font-style: italic;
    color: #FF9900;
    font-family: "Times New Roman", Times, serif;
  }

  .style8 {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 18px;
    margin-left: 20px;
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
    border: 2px solid black;
  }
  -->
</style>
<pre>
<?php //print_r($cust_detail);
?>
<?php //print_r($trob_detail);
?>
<?php //print_r($ack_detail);
?>
<?php //print_r($user_sign);
?>
<?php //print_r($trob_sign);
?>
</pre>
<table width="1029" border="2" class="tengah" cellspacing="0">
  <tr>
    <td width="243" rowspan="4" class="style8">
      <div align="center"><img src="<?php echo base_url(); ?>assets/images/logo3.png" width="215" height="50" /></div>
    </td>
    <td colspan="2" rowspan="4" class="style8">
      <div align="center" class="style6">WORK ORDER</div>
    </td>
    <td width="78" class="style8"><strong>Doc. No</strong></td>
    <td width="161" class="style8"><strong>ARKA/ITY/IV/02.02</strong></td>
  </tr>
  <tr>
    <td class="style8"><strong>Rev. No</strong></td>
    <td class="style8"><strong>2</strong></td>
  </tr>
  <tr>
    <td class="style8"><strong>Eff. Date</strong></td>
    <td class="style8"><strong>1-Jan-17</strong></td>
  </tr>
  <tr>
    <td class="style8"><strong>Page</strong></td>
    <td class="style8"><strong>1</strong></td>
  </tr>
  <tr>
    <td colspan="5" class="style8"><strong>Work Order Number:&nbsp;&nbsp;<?php echo $cust_detail->no_wo; ?></strong></td>
  </tr>
  <tr>
    <td colspan="3" bgcolor="#999999" class="style8">
      <div align="center"><strong>Date Request</strong></div>
    </td>
    <td colspan="2" bgcolor="#999999" class="style8">
      <div align="center"><strong>Place</strong></div>
    </td>
  </tr>
  <tr>
    <td height="48" colspan="3" class="style8">
      <div align="center"><?php echo $cust_detail->date; ?></div>
    </td>
    <td colspan="2" class="style8">
      <div align="center"><?php echo $cust_detail->place; ?></div>
    </td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8"><strong>CUSTOMER DETAIL</strong></td>
  </tr>
  <tr>
    <td class="style8"><strong>Name</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->name; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>NIK</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->nik; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>Department / Division</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->nama_dept; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>Position</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->nama_jabatan; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>Project</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->kode_project; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>Contact Person</strong></td>
    <td colspan="4" class="style8"><?php echo $cust_detail->cp; ?></td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8"><strong>CUSTOMER ISSUES</strong></td>
  </tr>
  <tr>
    <td height="96" colspan="5" class="style8"><?php echo $cust_detail->issue; ?></td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8"><strong>TROUBLESHOOTER</strong></td>
  </tr>
  <tr>
    <td class="style8"><strong>Name</strong></td>
    <td colspan="4" class="style8"><?php echo $trob_detail['nama']; ?></td>
  </tr>
  <tr>
    <td class="style8"><strong>Position</strong></td>
    <td colspan="4" class="style8"><?php echo $trob_detail['nama_jabatan']; ?></td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8"><strong>REPAIR DETAIL</strong></td>
  </tr>
  <tr>
    <td class="style8">
      <div align="center"><strong>Unit</strong></div>
    </td>
    <td colspan="4" class="style8">
      <div align="center"><strong>Repair Description</strong></div>
    </td>
  </tr>
  <tr>
    <td height="95" class="style8">
      <div align="center"><?php echo $cust_detail->unit; ?></div>
    </td>
    <td colspan="4" class="style8"><?php echo $cust_detail->desc; ?></td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8"><strong>COMMENTS</strong></td>
  </tr>
  <tr>
    <td colspan="2" class="style8">
      <div align="center"><strong>CUSTOMER COMMENTS</strong></div>
    </td>
    <td colspan="3" class="style8">
      <div align="center"><strong>TROUBLESHOOTER COMMENTS</strong></div>
    </td>
  </tr>
  <tr>
    <td height="128" colspan="2" class="style8"><?php echo $cust_detail->cust_comment; ?>
      <table width="105" height="87" border="0" align="right" cellpadding="0" cellspacing="0">
      </table>
    </td>
    <td colspan="3" class="style8"><?php echo $cust_detail->trob_comment; ?>
      <table width="105" height="87" border="0" align="right" cellpadding="0" cellspacing="0">
      </table>
    </td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#FFFFFF" class="style8">&nbsp;</td>
  </tr>
  <tr>
    <td class="style8">
      <div align="center">Proposed By</div>
    </td>
    <td width="248" class="style8">
      <div align="center">Acknowledged By</div>
    </td>
    <td width="246" class="style8">
      <div align="center">Approved By</div>
    </td>
    <td colspan="2" class="style8">
      <div align="center">Technician</div>
    </td>
  </tr>
  <tr>
    <td height="148" class="style8">
      <div align="center">
        <?php if ($user_sign == array()) : ?>
          <div align="center">-</div>
        <?php else : ?>
          <img src="<?php echo base_url(); ?>assets/images/signature/<?php echo $user_sign['name_file'] ?>" width="225" height="85" />
        <?php endif; ?>
      </div>
    </td>
    <td class="style8">
      <div align="center">
        <?php if ($cust_detail->app_status_l1 == "Waiting") : ?>
          <img src="<?php echo base_url(); ?>assets/images/waiting.png" width="225" height="85" />
        <?php elseif ($cust_detail->app_status_l1 == "Approved") : ?>
          <img src="<?php echo base_url(); ?>assets/images/approved.png" width="225" height="85" />
        <?php elseif ($cust_detail->app_status_l1 == "Disapproved") : ?>
          <img src="<?php echo base_url(); ?>assets/images/disapproved.png" width="225" height="85" />
        <?php endif; ?>
      </div>
    </td>
    <td class="style8">
      <div align="center">
        <?php if ($cust_detail->app_status_l2 == "Waiting") : ?>
          <img src="<?php echo base_url(); ?>assets/images/waiting.png" width="225" height="85" />
        <?php elseif ($cust_detail->app_status_l2 == "Approved") : ?>
          <img src="<?php echo base_url(); ?>assets/images/approved.png" width="225" height="85" />
        <?php elseif ($cust_detail->app_status_l2 == "Disapproved") : ?>
          <img src="<?php echo base_url(); ?>assets/images/disapproved.png" width="225" height="85" />
        <?php endif; ?>
      </div>
    </td>
    <td colspan="2" class="style8">
      <div align='center'>
        <?php if ($cust_detail->status == "Finished") : ?>
          <img src="<?php echo base_url(); ?>assets/images/finished.png" width="225" height="85" />
        <?php endif; ?>
      </div>
    </td>
  </tr>
  <tr>
    <td class="style8">
      <div align="center"><?php echo $cust_detail->name; ?></div>
    </td>
    <td class="style8">
      <div align="center"><?php echo $ack_detail['nama']; ?></div>
    </td>
    <td class="style8">
      <div align="center">Eko Huri Cahyono</div>
    </td>
    <td colspan="2" class="style8">
      <div align="center"><?php echo $trob_detail['nama']; ?></div>
    </td>
  </tr>
  <tr>
    <td colspan="5" bgcolor="#999999" class="style8">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="5" class="style8">
      <p align="center" class="style7">Semua piranti lunak atau piranti penunjang yang tidak berhubungan dengan pekerjaan tidak diperbolehkan untuk diinstall</p>
      <p align="center" class="style7">User tidak diperbolehkan untuk melakukan penambahan, pengurangan komponen atau modifikasi pada perangkat keras milik PT. ARKANANTA APTA PRATISTA</p>
    </td>
  </tr>
  <tr>
    <td colspan="5" class="style8">
      <div align="left">
        <p>
          <span class="style7">Ketentuan Persyaratan:</span><br>
          <span class="style7">1. Penerbitan form Work Order harus dengan persetujuan atau sepengetahuan pimpinan departemen yang terkait.</span><br>
          <span class="style7">2.Penerbit form Work Order bertanggung jawab sepenuhnya dengan hal dan akibat yang terjadi apabila dikemudian hari isi dari form WO tersebut diketahui tidak disetujui oleh masing-masing nama yang tertera pada kolom Approval</span>
        </p>
      </div>
    </td>
  </tr>
</table>