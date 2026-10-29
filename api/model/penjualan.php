<?php
include_once("../config/configuration.php");
class Penjualan{
	public function add_penjualan($username,$id_mitra,$id_outlet,$id_sesi,$id_pelanggan){	 
		global $pdo; 
		$qry="SELECT*from tb_penjualan where id_mitra=? and id_outlet=? order by datecreated desc limit 1 ";
		$stmt = $pdo->prepare($qry);
		$stmt->execute([$id_mitra,$id_outlet]);
		if($row = $stmt->fetch()){
			$no = $row['id']+1;
				$nums_no=strlen($no);
				if($nums_no=='1'){
					$dNo='00000';
				}else if($nums_no=='2'){
					$dNo='0000';
				}else if($nums_no=='3'){
					$dNo='000';
				}else if($nums_no=='4'){
					$dNo='00';
				}else if($nums_no=='5'){
					$dNo='0';
				}else{
					$dNo='';
				}
				$kode="POS/".$id_mitra.'/'.$id_outlet.'/'.$dNo.$no;
		}else{
			$currdate=date('Y_m_d_H_i_s');
			$kode="POS/".$id_mitra.'/'.$id_outlet.'/'.$currdate;
		}
		$qry="insert into tb_penjualan set username=?,id_mitra=?,id_outlet=?,id_sesi=?,id_pelanggan=?,kode=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$username,$id_mitra,$id_outlet,$id_sesi,$id_pelanggan,$kode])){
			
			$qry="SELECT*from tb_penjualan where username=? and id_mitra=? and id_outlet=? and id_sesi=? order by datecreated desc limit 1 ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$username,$id_mitra,$id_outlet,$id_sesi]);
			if($row = $stmt->fetch()){
				 $data=$row;
				 $id_penjualan=$row["id"];
			}
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'data' => $data							
						);
			$riwayat="melakukan transaksi baru";
			$qryriwayat="insert into tb_riwayat_penjualan set username=?,id_penjualan=?,riwayat=?";
			$stmtriwayat = $pdo->prepare($qryriwayat);
			$stmtriwayat->execute([$username,$id_penjualan,$riwayat]);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 
	public function bayar_penjualan2($catatan,$diskon,$pajak,$service,$diterima,$kembalian,$id_penjualan,$metode_bayar,$id_pelanggan,$table,$cover){	 
		global $pdo; 
		global $path; 		
		$qry="update tb_penjualan set catatan=?,diskon=?,pajak=?,service=?,diterima=?,kembalian=?,status=1,metode_bayar=?,id_pelanggan=?,meja=?,cover=? where id=?";
		$qrycek="update tb_penjualan set catatan='$catatan',diskon=$diskon,pajak=$pajak,diterima=$diterima,kembalian=$kembalian,status=1,metode_bayar='$metode_bayar',id_pelanggan=$id_pelanggan where id=$id_penjualan";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$catatan,$diskon,$pajak,$service,$diterima,$kembalian,$metode_bayar,$id_pelanggan,$table,$cover,$id_penjualan])){
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,tb_pelanggan.nama as nama_pelanggan
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
	INNER JOIN `pato_db`.`tb_pelanggan` 
        ON (`tb_penjualan`.`id_pelanggan` = `tb_pelanggan`.`id`)
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id=? ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_penjualan]);
			if($row = $stmt->fetch()){
				 
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qry="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
				 $stmt = $pdo->prepare($qry);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  $data=array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'nama_pelanggan' => $row['nama_pelanggan'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'pajak' => $row['pajak'],
							'service' => $row['service'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						);
				
				 $response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qrycek,
							'path' => $path,							
							'data' => $data	 						
						);
				$riwayat= "melakukan transaksi pembayaran";
				$qryriwayat="insert into tb_riwayat_penjualan set username=?,id_penjualan=?,riwayat=?";
				$stmtriwayat = $pdo->prepare($qryriwayat);
				$stmtriwayat->execute([$row['username'],$id_penjualan,$riwayat]);
			}else{
					$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
			}				
			
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function bayar_penjualan($catatan,$diskon,$pajak,$service,$diterima,$kembalian,$id_penjualan,$metode_bayar,$id_pelanggan){	 
		global $pdo; 
		global $path; 		
		$qry="update tb_penjualan set catatan=?,diskon=?,pajak=?,service=?,diterima=?,kembalian=?,status=1,metode_bayar=?,id_pelanggan=? where id=?";
		$qrycek="update tb_penjualan set catatan='$catatan',diskon=$diskon,pajak=$pajak,diterima=$diterima,kembalian=$kembalian,status=1,metode_bayar='$metode_bayar',id_pelanggan=$id_pelanggan where id=$id_penjualan";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$catatan,$diskon,$pajak,$service,$diterima,$kembalian,$metode_bayar,$id_pelanggan,$id_penjualan])){
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,tb_pelanggan.nama as nama_pelanggan
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
	INNER JOIN `pato_db`.`tb_pelanggan` 
        ON (`tb_penjualan`.`id_pelanggan` = `tb_pelanggan`.`id`)
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id=? ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_penjualan]);
			if($row = $stmt->fetch()){
				 
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qry="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
				 $stmt = $pdo->prepare($qry);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  $data=array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'nama_pelanggan' => $row['nama_pelanggan'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'pajak' => $row['pajak'],
							'service' => $row['service'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						);
				
				 $response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qrycek,
							'path' => $path,							
							'data' => $data	 						
						);
				$riwayat= "melakukan transaksi pembayaran";
				$qryriwayat="insert into tb_riwayat_penjualan set username=?,id_penjualan=?,riwayat=?";
				$stmtriwayat = $pdo->prepare($qryriwayat);
				$stmtriwayat->execute([$row['username'],$id_penjualan,$riwayat]);
			}else{
					$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
			}				
			
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function simpan_penjualan2($catatan,$id_penjualan,$dp,$metode_bayar_dp,$table,$cover){	 
		global $pdo; 
		global $path; 		
		$qry="update tb_penjualan set catatan=?,status=2,dp=?,metode_bayar_dp=?,meja=?,cover=? where id=?";
		$qrycek="update tb_penjualan set catatan='$catatan',status=2,dp=$dp,metode_bayar_dp='$metode_bayar_dp',table='$table',cover=$cover where id=$id_penjualan"; 
		//echo $qrycek;
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$catatan,$dp,$metode_bayar_dp,$table,$cover,$id_penjualan])){
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id=? ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_penjualan]);
			if($row = $stmt->fetch()){
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qry="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
				 $stmt = $pdo->prepare($qry);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  $data=array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'service' => $row['service'],
							'pajak' => $row['pajak'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						);
				
				 $response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qrycek,
							'path' => $path,							
							'data' => $data	 						
						);
				$riwayat= "melakukan transaksi penyimpanan";
				$qryriwayat="insert into tb_riwayat_penjualan set username=?,id_penjualan=?,riwayat=?";
				$stmtriwayat = $pdo->prepare($qryriwayat);
				$stmtriwayat->execute([$row['username'],$id_penjualan,$riwayat]);
			}else{
					$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
			}				
			
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function simpan_penjualan($catatan,$id_penjualan,$dp,$metode_bayar_dp){	 
		global $pdo; 
		global $path; 		
		$qry="update tb_penjualan set catatan=?,status=2,dp=?,metode_bayar_dp=? where id=?";
		$qrycek="update tb_penjualan set catatan='$catatan',status=2,dp=$dp,metode_bayar_dp='$metode_bayar_dp' where id=$id_penjualan"; 
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$catatan,$dp,$metode_bayar_dp,$id_penjualan])){
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id=? ";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_penjualan]);
			if($row = $stmt->fetch()){
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qry="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
				 $stmt = $pdo->prepare($qry);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  $data=array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'service' => $row['service'],
							'pajak' => $row['pajak'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						);
				
				 $response=array(
							'status' => 1,
							'message' =>'Sukses',
							'qry' => $qrycek,
							'path' => $path,							
							'data' => $data	 						
						);
				$riwayat="melakukan transaksi penyimpanan";
				$qryriwayat="insert into tb_riwayat_penjualan set username=?,id_penjualan=?,riwayat=?";
				$stmtriwayat = $pdo->prepare($qryriwayat);
				$stmtriwayat->execute([$row['username'],$id_penjualan,$riwayat]);
			}else{
					$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
			}				
			
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal' ,
							'qry' => $qrycek,
							'data' => $data
						);
		}
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function penjualan_draft($id_mitra,$id_outlet,$tanggal,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 		
		$data=array();
		 
	 
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id_outlet=? and tb_penjualan.datecreated like '$tanggal%' and tb_penjualan.status=2 ORDER BY tb_penjualan.`datecreated` DESC
		limit ?,?
		";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_outlet,$start,$limit]);
			foreach ($stmt as $row){
	 
				$id_penjualan=$row['id'];
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qrydetail="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'pajak' => $row['pajak'],
							'service' => $row['service'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						));
				
				 
			} 	
				$response=array(
							'status' => 1,
							'message' =>'Sukses',
						 
							'path' => $path,							
							'data' => $data	 						
						);			
			
	 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	public function riwayat_penjualan($id_mitra,$id_outlet,$tanggal,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 		
		$data=array();
		 
	 
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id_outlet=? and tb_penjualan.datecreated like '$tanggal%' and tb_penjualan.status=1 ORDER BY tb_penjualan.`datecreated` DESC
		limit ?,?
		";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_outlet,$start,$limit]);
			foreach ($stmt as $row){
	 
				$id_penjualan=$row['id'];
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qrydetail="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'pajak' => $row['pajak'],
							'service' => $row['service'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						));
				
				 
			} 	
				$response=array(
							'status' => 1,
							'message' =>'Sukses',
						 
							'path' => $path,							
							'data' => $data	 						
						);			
			
	 
		header('Content-Type: application/json');
		echo json_encode($response);
	} 
	public function cari_penjualan($id_mitra,$id_outlet,$cari,$page){
		$start = 0; 
		$limit = 12; 
		$start = ($page - 1) * $limit; 
		global $pdo; 
		global $path; 		
		$data=array();
		 
		 
			$qry="SELECT
    `tb_penjualan`.*
    , `tb_sesi`.`kode` AS kode_sesi
    , `tb_outlet`.`nama` AS nama_outlet
	,tb_outlet.`alamat` AS alamat_outlet
       ,tb_mitra.`kode` AS kode_mitra
    , `tb_mitra`.`nama` AS nama_mitra
    ,tb_mitra.`logo` AS logo_mitra
    , `tb_user`.`nama` AS nama_petugas
	,coalesce((SELECT SUM(tb_detail_penjualan.`subtotal`)FROM tb_detail_penjualan WHERE tb_detail_penjualan.`id_penjualan`=tb_penjualan.id),0) AS subtotal
FROM
    `pato_db`.`tb_penjualan`
    INNER JOIN `pato_db`.`tb_sesi` 
        ON (`tb_penjualan`.`id_sesi` = `tb_sesi`.`id`)
    INNER JOIN `pato_db`.`tb_petugas` 
        ON (`tb_sesi`.`username` = `tb_petugas`.`username`)
    INNER JOIN `pato_db`.`tb_outlet` 
        ON (`tb_petugas`.`id_outlet` = `tb_outlet`.`id`)
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_petugas`.`id_mitra` = `tb_mitra`.`id`)
    INNER JOIN `pato_db`.`tb_user` 
        ON (`tb_petugas`.`username` = `tb_user`.`username`) where tb_penjualan.id_outlet=? and tb_penjualan.kode like '%$cari%' and tb_penjualan.status=1 or tb_penjualan.catatan like '%$cari%'
		ORDER BY tb_penjualan.`datecreated` DESC
		limit ?,?
		";
			$stmt = $pdo->prepare($qry);
			$stmt->execute([$id_outlet,$start,$limit]);
			foreach ($stmt as $row){
	 
				$id_penjualan=$row['id'];
				$subtotal=$row['subtotal'];
				$diskon=$row['diskon'];
				$pajak=$row['pajak'];
				$service=$row['service'];
				$subtotal=$subtotal-$diskon+$pajak+$service;
				 $detail=array();
				 $qrydetail="SELECT
    `tb_detail_penjualan`.*
    , `tb_produk`.`kode` AS kode_produk
    , `tb_produk`.`nama` AS nama_produk
    , `tb_produk`.`foto` AS foto_produk
    , `tb_uom`.`nama` AS nama_satuan
FROM
    `pato_db`.`tb_detail_penjualan`
    INNER JOIN `pato_db`.`tb_produk` 
        ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`)
    INNER JOIN `pato_db`.`tb_uom` 
        ON (`tb_produk`.`id_uom` = `tb_uom`.`id`) where tb_detail_penjualan.id_penjualan=? ";
		  
				 $stmt = $pdo->prepare($qrydetail);
				 $stmt->execute([$id_penjualan]);
				 while($row2 = $stmt->fetch()){
					  array_push($detail,$row2);
				 }
				  array_push($data,array(
							'id' => $row['id'],
							'kode' => $row['kode'],
							'id_sesi' => $row['id_sesi'],	
							'id_mitra' => $row['id_mitra'],
							'id_outlet' => $row['id_outlet'],						
							'id_pelanggan' => $row['id_pelanggan'],
							'catatan' => $row['catatan'],
							'status' => $row['status'],
							'datecreated' => $row['datecreated'],
							'diterima' => $row['diterima'],
							'kembalian' => $row['kembalian'],
							'username' => $row['username'],
							'metode_bayar' => $row['metode_bayar'],
							'kode_sesi' => $row['kode_sesi'],
							'nama_outlet' => $row['nama_outlet'],
							'alamat_outlet' => $row['alamat_outlet'],
							'kode_mitra' => $row['kode_mitra'],
							'logo_mitra' => $row['logo_mitra'],
							'nama_mitra' => $row['nama_mitra'],
							'nama_petugas' => $row['nama_petugas'],
							'subtotal' => $subtotal,
							'dp' => $row['dp'],
							'metode_bayar_dp' => $row['metode_bayar_dp'],
							'pajak' => $row['pajak'],
							'service' => $row['service'],
							'diskon' => $row['diskon'],
							'table' => $row['meja'],
							'cover' => $row['cover'],
							'detail' => $detail								
						));
				
				 
			} 	
				$response=array(
							'status' => 1,
							'message' =>'Sukses',
						 
							'path' => $path,							
							'data' => $data	 						
						);			
			
	 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
}

 ?>