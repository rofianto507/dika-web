<?php
require_once "model/produk.php";
$obj = new Produk();
$request_method=$_SERVER["REQUEST_METHOD"];
switch ($request_method) {
	case 'GET':
		$page=intval($_GET["page"]);
			if(!empty($_GET["id_mitra"])){
				$id_mitra=intval($_GET["id_mitra"]);
				if(!empty($_GET["cari"])){
					$cari=$_GET["cari"];
					$obj->cari_produk($id_mitra,$page,$cari);
				}else{
					if(!empty($_GET["id_kategori"])){
						$id_kategori=intval($_GET["id_kategori"]);
						if(!empty($_GET["id_outlet"])){
							$id_outlet=intval($_GET["id_outlet"]);
							if(!empty($_GET["cari"])){
								$cari=$_GET["cari"];
								$obj->get_produk_outlet_kategori_cari($id_mitra,$id_outlet,$id_kategori,$page,$cari);
							}else{
								$obj->get_produk_outlet_kategori($id_mitra,$id_outlet,$id_kategori,$page);
							}
							
							 
						}else{
							$obj->get_produk_kategori($id_mitra,$id_kategori,$page);
						}											
					}else{
						if(!empty($_GET["favorit"])){	
								$favorit=intval($_GET["favorit"]);
								$id_outlet=intval($_GET["id_outlet"]);
								$obj->get_produk_favorit($id_mitra,$id_outlet,$page,$favorit);
							}else{
								if(!empty($_GET["id_outlet"])){
									$id_outlet=intval($_GET["id_outlet"]);
									$obj->get_produk_outlet($id_mitra,$id_outlet,$page);
								}else{
									$obj->get_produk($id_mitra,$page);
								}
							}
					}
				}
			}
			
			break;

	default:
			header("HTTP/1.0 405 Method Not Allowed");
			break;
}




?>