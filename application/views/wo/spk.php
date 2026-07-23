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
	font-family: "Times New Roman", Times, serif;
}
.style8 {font-family: Arial, Helvetica, sans-serif;
font-size:18px;
margin-left:20px;
}
.style9 {font-size: 10px}
.style10 {font-size: 12px}
.tengah {position: absolute;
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
<?php //print_r($cust_detail);?>
<?php //print_r($trob_detail);?>
<?php //print_r($ack_detail);?>
<?php //print_r($user_sign);?>
<?php //print_r($trob_sign);?>
</pre>

<tr>
    <td width="243" rowspan="4" class="style8"><div align="left"><img src="<?php echo base_url();?>assets/images/logo3.png" width="215" height="50" /></div></td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td colspan="2" class="style8"><div align="center" class="style6"><u>SURAT PERINTAH KERJA</u></div></td>
	<td colspan="5" class="style8"><div align="center" class="style8">No : &nbsp;&nbsp;<?php echo $cust_detail->no_wo; ?></div></td>
</tr>
<br>
<br>
<br>
<table width ="512" cellspacing="0">
<tr>
	<td colspan="5" class="style8"><div align="left" class="style8">WO No. Ref</div></td>
	<td colspan="5" class="style8"><div align="left" class="style8">: &nbsp;<?php echo $cust_detail->no_wo; ?></div></td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="left" class="style8">Date</div></td>
	<td colspan="5" class="style8"><div align="left" class="style8">: &nbsp;<?php echo $cust_detail->date; ?></div></td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="left" class="style8">Requester</div></td>
	<td colspan="5" class="style8"><div align="left" class="style8">: &nbsp;<?php echo $cust_detail->name; ?></div></td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="left" class="style8">Project</div></td>
	<td colspan="5" class="style8"><div align="left" class="style8">: &nbsp;<?php echo $cust_detail->kode_project; ?></div></td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="left" class="style8">IT Troubleshooter</div></td>
	<td colspan="5" class="style8"><div align="left" class="style8">: &nbsp;<?php echo $trob_detail['nama']; ?></div></td>
</tr>
</table>
<br>
<br>
	<p class="style8">Dengan ini menugaskan Sdr. <?php echo $trob_detail['nama']; ?> untuk melakukan Pengecekan / Perbaikan dengan keterangan Issue sebagai berikut : </p>
	<p class="style8"><?php echo $cust_detail->issue; ?></p>
	<p class="style8">Demikian surat Penugasan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
<br>
<br>
<br>
<table width="750" cellspacing="0">
<tr>
	<td colspan="5" class="style8"><div align="center" class="style8">Dibuat Oleh</div></td>
	<td colspan="5" class="style8"><div align="center" class="style8">Mengetahui</div></td>
	<td colspan="5" class="style8"><div align="center" class="style8">Diterima Oleh</div></td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="center" class="style8"><u>Eko Huri C</u></div></td>
	<td colspan="5" class="style8"><div align="center" class="style8"><u>Rachman Yulikiswanto</u></div></td>
	<td colspan="5" class="style8"><div align="center" class="style8"><u><?php echo $cust_detail->name; ?></div></td>
</tr>
<tr>
	<td colspan="5" class="style8"><div align="center" class="style8">IT Section Head</div></td>
	<td colspan="5" class="style8"><div align="center" class="style8">Acc & IT Manager</div></td>
	<td colspan="5" class="style8"><div align="center" class="style8"><?php echo $cust_detail->nama_jabatan; ?></div></td>
</tr>	
</table>