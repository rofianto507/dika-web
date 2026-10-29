<?php
function get_tanggal($tanggalan){
	$bln=date_format($tanggalan,"F");
	$tgl=date_format($tanggalan,"d");
	$thn=date_format($tanggalan,"Y");
	if($bln=="January"){
		$bulan="Januari";
	}else if($bln=="February"){
		$bulan="Februari";
	}else if($bln=="March"){
		$bulan="Maret";
	}else if($bln=="April"){
		$bulan="April";
	}else if($bln=="May"){
		$bulan="Mei";
	}else if($bln=="June"){
		$bulan="Juni";
	}else if($bln=="July"){
		$bulan="Juli";
	}else if($bln=="August"){
		$bulan="Agustus";
	}else if($bln=="September"){
		$bulan="September";
	}else if($bln=="October"){
		$bulan="Oktober";
	}else if($bln=="November"){
		$bulan="November";
	}else if($bln=="December"){
		$bulan="Desember";
	}
	return $tgl." ".$bulan." ".$thn;
}
function get_hari($tanggalan){
	 
	$d=date_format($tanggalan,"D");
 
	if($d=="Mon"){
		$hari="SENIN";
	}else if($d=="Tue"){
		$hari="SELASA";
	}else if($d=="Wed"){
		$hari="RABU";
	}else if($d=="Thu"){
		$hari="KAMIS";
	}else if($d=="Fri"){
		$hari="JUMAT";
	}else if($d=="Sat"){
		$hari="SABTU";
	}else if($d=="Sun"){
		$hari="MINGGU";
	}
	return $hari;
}
	
?>
