<?php
// Pustaka bersama API v2: respons JSON, input, autentikasi token, dan konteks kasir
include_once(__DIR__."/../../../config/configuration.php");
include_once(__DIR__."/../../../config/auth.php");

const TOKEN_UMUR_HARI = 30;

class ApiError extends Exception{
	public $http;
	public function __construct($message, $http = 400){
		parent::__construct($message);
		$this->http = $http;
	}
}

function kirim($data = null, $message = "Sukses", $http = 200){
	http_response_code($http);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode(['status' => 1, 'message' => $message, 'data' => $data], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	exit;
}

function gagal($message, $http = 400){
	http_response_code($http);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode(['status' => 0, 'message' => $message, 'data' => null], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	exit;
}

// Body JSON (atau form biasa) digabung jadi satu array
function input(){
	static $data = null;
	if($data === null){
		$raw = file_get_contents('php://input');
		$json = json_decode($raw, true);
		$data = is_array($json) ? $json : $_POST;
	}
	return $data;
}

function ambil($key, $default = null){
	$in = input();
	return array_key_exists($key, $in) ? $in[$key] : $default;
}

function query_param($key, $default = null){
	return isset($_GET[$key]) && $_GET[$key] !== "" ? $_GET[$key] : $default;
}

function halaman(){
	$page = max(1, (int)query_param("page", 1));
	$limit = min(100, max(1, (int)query_param("limit", 20)));
	return [$page, $limit, ($page - 1) * $limit];
}

function token_dari_header(){
	$h = "";
	foreach(['HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION'] as $k){
		if(!empty($_SERVER[$k])){
			$h = $_SERVER[$k];
			break;
		}
	}
	if($h === "" && function_exists('getallheaders')){
		foreach(getallheaders() as $nama => $nilai){
			if(strtolower($nama) === 'authorization'){
				$h = $nilai;
			}
		}
	}
	if(preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($h), $m)){
		return strtolower($m[1]);
	}
	return null;
}

function buat_token($pdo, $user, $device){
	$token = bin2hex(random_bytes(32));
	$stmt = $pdo->prepare("insert into tb_api_token set id_user=?,username=?,id_mitra=?,id_outlet=?,token_hash=?,device=?,expires_at=DATE_ADD(NOW(), INTERVAL ".TOKEN_UMUR_HARI." DAY)");
	$stmt->execute([$user["id"], $user["username"], $user["id_mitra"], $user["id_outlet"], hash('sha256', $token), mb_substr((string)$device, 0, 100)]);
	return $token;
}

// Data kasir lengkap (user + petugas + outlet + mitra) berdasarkan username
function data_kasir($pdo, $username){
	$stmt = $pdo->prepare("SELECT tb_user.id, tb_user.username, tb_user.password, tb_user.nama, tb_user.foto, tb_user.akses, tb_user.status, tb_mitra.status AS status_mitra
		, tb_petugas.id_mitra, tb_petugas.id_outlet
		, tb_mitra.nama AS nama_mitra, tb_mitra.kode AS kode_mitra, tb_mitra.logo AS logo_mitra
		, tb_outlet.nama AS nama_outlet, tb_outlet.alamat AS alamat_outlet, tb_outlet.hp AS hp_outlet, tb_outlet.pajak, tb_outlet.service
		FROM tb_user
		INNER JOIN tb_petugas ON tb_petugas.username = tb_user.username
		INNER JOIN tb_mitra ON tb_mitra.id = tb_petugas.id_mitra
		INNER JOIN tb_outlet ON tb_outlet.id = tb_petugas.id_outlet
		WHERE tb_user.username=? LIMIT 1");
	$stmt->execute([$username]);
	return $stmt->fetch();
}

// Wajib login: kembalikan konteks kasir dari token, atau hentikan dengan 401
function kasir_login($pdo){
	static $ctx = null;
	if($ctx !== null){
		return $ctx;
	}
	$token = token_dari_header();
	if($token === null){
		gagal("Silakan login terlebih dahulu", 401);
	}
	$stmt = $pdo->prepare("SELECT * FROM tb_api_token WHERE token_hash=? AND revoked=0 AND expires_at > NOW() LIMIT 1");
	$stmt->execute([hash('sha256', $token)]);
	$tok = $stmt->fetch();
	if(!$tok){
		gagal("Sesi login berakhir, silakan login kembali", 401);
	}
	$kasir = data_kasir($pdo, $tok["username"]);
	if(!$kasir || (int)$kasir["status"] !== 0 || (int)$kasir["status_mitra"] !== 0){
		gagal("Akun tidak aktif", 401);
	}
	// Perpanjang masa berlaku saat dipakai
	$pdo->prepare("UPDATE tb_api_token SET last_used=NOW(), expires_at=DATE_ADD(NOW(), INTERVAL ".TOKEN_UMUR_HARI." DAY) WHERE id=?")->execute([$tok["id"]]);
	unset($kasir["password"]);
	$kasir["id_token"] = $tok["id"];
	$ctx = $kasir;
	return $ctx;
}

// Profil kasir yang aman dikirim ke aplikasi
function profil_kasir($k){
	global $path;
	return [
		'user' => ['id' => (int)$k["id"], 'username' => $k["username"], 'nama' => $k["nama"], 'foto' => $k["foto"], 'akses' => (int)$k["akses"]],
		'mitra' => ['id' => (int)$k["id_mitra"], 'nama' => $k["nama_mitra"], 'kode' => $k["kode_mitra"], 'logo' => $k["logo_mitra"]],
		'outlet' => ['id' => (int)$k["id_outlet"], 'nama' => $k["nama_outlet"], 'alamat' => $k["alamat_outlet"], 'hp' => $k["hp_outlet"], 'pajak' => (float)$k["pajak"], 'service' => (float)$k["service"]],
		'base_url' => $path,
	];
}

function angka($v, $nama){
	if(!is_numeric($v)){
		throw new ApiError("$nama harus berupa angka", 422);
	}
	return (float)$v;
}
?>
