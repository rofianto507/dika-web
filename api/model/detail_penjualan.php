<?php
include_once("../config/configuration.php");
class DetailPenjualan{
	public function add_detail_penjualan($id_penjualan,$id_produk,$harga,$qty,$subtotal,$catatan){	 
		global $pdo; 
		 
		$qry="insert into tb_detail_penjualan set id_penjualan=?,id_produk=?,harga=?,qty=?,subtotal=?,catatan=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$id_penjualan,$id_produk,$harga,$qty,$subtotal,$catatan])){
			//get penjualan
			$stmt3 = $pdo->prepare("SELECT * from tb_penjualan where id=?");
			$stmt3->execute([$id_penjualan]);
			$row3 = $stmt3->fetch();
			$id_mitra=$row3["id_mitra"]; 
			$id_outlet=$row3["id_outlet"]; 
			$kode=$row3["kode"]; 
			$tipe="DEDUCTION";
			$catatan="Pengurangan stok dari penjualan $kode";
			//stok
			$qry2 = "insert into tb_stok set tipe=?,stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?,ref=?";
			$stmt2 = $pdo->prepare($qry2);	
			if($stmt2->execute([$tipe,$qty,$id_mitra,$id_outlet,$id_produk,$catatan,$id_penjualan])){ 
				$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'data' => $data							
						);
			}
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
	public function update_detail_penjualan($id_penjualan,$id_produk,$harga,$qty,$subtotal,$catatan){	 
		global $pdo; 
		//get penjualan
		$stmt3 = $pdo->prepare("SELECT * from tb_penjualan where id=?");
		$stmt3->execute([$id_penjualan]);
		$row3 = $stmt3->fetch();
		$id_mitra=$row3["id_mitra"]; 
		$id_outlet=$row3["id_outlet"]; 
		$kode=$row3["kode"]; 
		//get detail penjualan
		$stmt2 = $pdo->prepare("SELECT * from tb_detail_penjualan where id_penjualan=? and id_produk=?");
		$stmt2->execute([$id_penjualan,$id_produk]);
		$row2 = $stmt2->fetch();
		$qtyawal=$row2["qty"]; 
		$selisih=$qty-$qtyawal;
		if($selisih>0){
			$tipe="DEDUCTION";
			$catatan="Pengurangan stok dari penjualan $kode";
		}else{
			$tipe="ADDITION";
			$catatan="Penambahan stok dari penjualan $kode";
		}
			
		$qry="update tb_detail_penjualan set harga=?,qty=?,subtotal=?,catatan=? where id_penjualan=? and id_produk=?";
		//$qry2="update tb_detail_penjualan set harga=$harga,qty=$qty,subtotal=$subtotal,catatan='$catatan' where id_penjualan=$id_penjualan and id_produk=$id_produk";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$harga,$qty,$subtotal,$catatan,$id_penjualan,$id_produk])){
			
			//stok
			$qry5 = "insert into tb_stok set tipe=?,stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?,ref=?";
			$stmt5 = $pdo->prepare($qry5);	
			if($stmt5->execute([$tipe,abs($selisih),$id_mitra,$id_outlet,$id_produk,$catatan,$id_penjualan])){ 
				$response=array(
								'status' => 1,
								'message' =>"Sukses",
								'data' => $data							
							);
			}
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
	public function delete_detail_penjualan($id_penjualan,$id_produk){	 
		global $pdo; 
		//get penjualan
		$stmt3 = $pdo->prepare("SELECT * from tb_penjualan where id=?");
		$stmt3->execute([$id_penjualan]);
		$row3 = $stmt3->fetch();
		$id_mitra=$row3["id_mitra"]; 
		$id_outlet=$row3["id_outlet"]; 
		$kode=$row3["kode"]; 
		//get detail penjualan
		$stmt2 = $pdo->prepare("SELECT * from tb_detail_penjualan where id_penjualan=? and id_produk=?");
		$stmt2->execute([$id_penjualan,$id_produk]);
		$row2 = $stmt2->fetch();
		$qty=$row2["qty"]; 
		$tipe="ADDITION";
		$catatan="Penambahan stok dari penjualan $kode";
		
		$qry="delete from tb_detail_penjualan where id_penjualan=? and id_produk=?";
		$data=array();
		$stmt = $pdo->prepare($qry);
		if($stmt->execute([$id_penjualan,$id_produk])){
			//stok
			$qry5 = "insert into tb_stok set tipe=?,stok=?,id_mitra=?,id_outlet=?,id_produk=?,catatan=?,ref=?";
			$stmt5 = $pdo->prepare($qry5);	
			if($stmt5->execute([$tipe,$qty,$id_mitra,$id_outlet,$id_produk,$catatan,$id_penjualan])){  
				$response=array(
								'status' => 1,
								'message' =>'Sukses',
								'data' => $data							
							);
			}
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
	public function get_detail_penjualan($id_penjualan){	 
		global $pdo; 
		global $path; 
		$data=array();
		$qry="SELECT
		`tb_detail_penjualan`.*
		, `tb_produk`.`kode` AS kode_produk
		, `tb_produk`.`nama` AS nama_produk
		, `tb_produk`.`foto` AS foto_produk
	FROM
		`pato_db`.`tb_detail_penjualan`
		INNER JOIN `pato_db`.`tb_produk` 
			ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) where tb_detail_penjualan.id_penjualan=? ";
		$stmt = $pdo->prepare($qry); 	 
		$stmt->execute([$id_penjualan]);
		while($row = $stmt->fetch()){
			$data[]=$row;				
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
	public function get_detail_penjualan_produk($id_penjualan,$id_produk){	 
		global $pdo; 
		global $path; 
		$data=array();
		$qry="SELECT
		`tb_detail_penjualan`.*
		, `tb_produk`.`kode` AS kode_produk
		, `tb_produk`.`nama` AS nama_produk
		, `tb_produk`.`foto` AS foto_produk
	FROM
		`pato_db`.`tb_detail_penjualan`
		INNER JOIN `pato_db`.`tb_produk` 
			ON (`tb_detail_penjualan`.`id_produk` = `tb_produk`.`id`) where tb_detail_penjualan.id_penjualan=? and tb_detail_penjualan.id_produk=? limit 1";
		$stmt = $pdo->prepare($qry); 	 
		$stmt->execute([$id_penjualan,$id_produk]);
		if($row = $stmt->fetch()){
			$data[]=$row;
			$response=array(
							'status' => 1,
							'message' =>'Sukses',
							'path' => $path,
							'data' => $data							
						);
		}else{
			$response=array(
							'status' => 0,
							'message' =>'Gagal',
							'path' => $path,
							'data' => $data							
						);
		}			
			
		 
		header('Content-Type: application/json');
		echo json_encode($response);
	}
	 
}

 ?>