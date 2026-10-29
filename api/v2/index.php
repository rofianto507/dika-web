<?php
// Router API v2 untuk aplikasi DIKA Kasir (Flutter)
require_once __DIR__."/../../config/batas_sesi.php";
require_once __DIR__."/../../config/hapus_akun.php";
require_once __DIR__."/inc/lib.php";
require_once __DIR__."/inc/auth.php";
require_once __DIR__."/inc/master.php";
require_once __DIR__."/inc/sesi.php";
require_once __DIR__."/inc/penjualan.php";

$route = trim(isset($_GET["route"]) ? $_GET["route"] : "", "/");
$method = $_SERVER["REQUEST_METHOD"];

$rute = [
	"POST auth/login" => "auth_login",
	"POST auth/logout" => "auth_logout",
	"GET me" => "auth_me",
	"POST auth/password" => "auth_password",
	"POST akun/hapus" => "auth_hapus_akun",
	"GET shift" => "master_shift",
	"GET meja" => "master_meja",
	"GET kategori" => "master_kategori",
	"GET produk" => "master_produk",
	"GET pelanggan" => "master_pelanggan",
	"GET metode-bayar" => "master_metode_bayar",
	"GET struk" => "master_struk",
	"GET sesi/aktif" => "sesi_aktif",
	"GET sesi/terakhir" => "sesi_terakhir",
	"POST sesi/buka" => "sesi_buka",
	"POST sesi/tutup" => "sesi_tutup",
	"GET penjualan" => "penjualan_daftar",
	"POST penjualan" => "penjualan_simpan",
];

try{
	if(isset($rute["$method $route"])){
		$rute["$method $route"]($pdo);
	}else if(preg_match('#^penjualan/(\d+)$#', $route, $m)){
		if($method === "GET"){
			penjualan_detail($pdo, $m[1]);
		}else if($method === "PUT"){
			penjualan_simpan($pdo, (int)$m[1]);
		}
	}
	gagal("Endpoint tidak ditemukan", 404);
}catch(ApiError $e){
	gagal($e->getMessage(), $e->http);
}catch(Throwable $e){
	error_log("API v2 ".$method." ".$route.": ".$e->getMessage());
	gagal("Terjadi kesalahan pada server", 500);
}
?>
