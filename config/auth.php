<?php
// Helper keamanan bersama: hash password, CSRF, dan escape output

// Hash baru selalu bcrypt (password_hash)
function hash_password($plain){
	return password_hash($plain, PASSWORD_DEFAULT);
}

// Cocokkan password; hash MD5 lama (32 hex) tetap diterima agar user lama bisa login.
// $perlu_rehash bernilai true bila hash perlu diganti ke format terbaru.
function verify_password($plain, $stored, &$perlu_rehash = false){
	$perlu_rehash = false;
	if(!is_string($stored) || $stored === ""){
		return false;
	}
	if(preg_match('/^[a-f0-9]{32}$/i', $stored)){
		$cocok = hash_equals(strtolower($stored), md5($plain));
		$perlu_rehash = $cocok;
		return $cocok;
	}
	if(password_verify($plain, $stored)){
		$perlu_rehash = password_needs_rehash($stored, PASSWORD_DEFAULT);
		return true;
	}
	return false;
}

// Simpan hash baru setelah login berhasil dengan hash lama
function rehash_password($pdo, $id_user, $plain){
	$stmt = $pdo->prepare("update tb_user set password=? where id=?");
	$stmt->execute([hash_password($plain), $id_user]);
}

function csrf_token(){
	if(session_status() !== PHP_SESSION_ACTIVE){
		session_start();
	}
	if(empty($_SESSION["csrf_token"])){
		$_SESSION["csrf_token"] = bin2hex(random_bytes(32));
	}
	return $_SESSION["csrf_token"];
}

function csrf_field(){
	return "<input type='hidden' name='csrf_token' value='".csrf_token()."'>";
}

function csrf_valid(){
	return isset($_POST["csrf_token"], $_SESSION["csrf_token"])
		&& is_string($_POST["csrf_token"])
		&& hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}

// Cek apakah user yang login berhak mengubah baris $id pada $tabel.
// Super admin (akses 0) boleh semua; mitra hanya data dengan id_mitra miliknya.
function boleh_ubah($pdo, $tabel, $id){
	if(!isset($_SESSION["akses"])){
		return false;
	}
	if((string)$_SESSION["akses"] === "0"){
		return true;
	}
	$id_mitra = isset($_SESSION["id_mitra"]) ? $_SESSION["id_mitra"] : 0;
	if($tabel == "tb_user"){
		$qry = "SELECT 1 FROM tb_user INNER JOIN tb_petugas ON tb_petugas.username=tb_user.username WHERE tb_user.id=? AND tb_petugas.id_mitra=? LIMIT 1";
	}else if(in_array($tabel, ["tb_aruskas","tb_aset","tb_aset_kategori","tb_aset_lokasi","tb_kategori","tb_outlet","tb_pelanggan","tb_penjualan","tb_produk","tb_rekening","tb_sesi","tb_shift","tb_stok_adj","tb_table","tb_uom"], true)){
		$qry = "SELECT 1 FROM `$tabel` WHERE id=? AND id_mitra=? LIMIT 1";
	}else{
		// tb_akun, tb_mitra, dan tabel lain hanya untuk super admin
		return false;
	}
	$stmt = $pdo->prepare($qry);
	$stmt->execute([$id, $id_mitra]);
	return (bool)$stmt->fetchColumn();
}

// Penjaga untuk aksi hapus/konfirmasi: wajib POST, token CSRF valid, dan data milik user
function wajib_aksi_sah($pdo, $tabel, $id){
	if($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid() || !boleh_ubah($pdo, $tabel, $id)){
		http_response_code(403);
		echo "<center><div class='alert alert-warning'><b>Aksi ditolak.</b> Muat ulang halaman lalu coba lagi.</div></center>";
		exit;
	}
}

function e($text){
	return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
?>
