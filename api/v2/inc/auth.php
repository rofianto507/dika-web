<?php
// Login, logout, profil, dan ganti password kasir

function auth_login($pdo){
	$username = trim((string)ambil("username", ""));
	$password = (string)ambil("password", "");
	if($username === "" || $password === ""){
		throw new ApiError("Username dan password wajib diisi", 422);
	}
	$kasir = data_kasir($pdo, $username);
	if(!$kasir || !verify_password($password, $kasir["password"], $perlu_rehash)){
		usleep(800000); // perlambat tebakan password
		throw new ApiError("Username atau password tidak cocok", 401);
	}
	if((int)$kasir["status"] !== 0 || (int)$kasir["status_mitra"] !== 0){
		throw new ApiError("Akun tidak aktif", 403);
	}
	if($perlu_rehash){
		rehash_password($pdo, $kasir["id"], $password);
	}
	$pdo->prepare("UPDATE tb_user SET lastin=NOW() WHERE id=?")->execute([$kasir["id"]]);
	$token = buat_token($pdo, $kasir, ambil("device", ""));
	$data = profil_kasir($kasir);
	$data['token'] = $token;
	$data['token_umur_hari'] = TOKEN_UMUR_HARI;
	kirim($data, "Login berhasil");
}

function auth_logout($pdo){
	$k = kasir_login($pdo);
	$pdo->prepare("UPDATE tb_api_token SET revoked=1 WHERE id=?")->execute([$k["id_token"]]);
	kirim(null, "Logout berhasil");
}

function auth_me($pdo){
	kirim(profil_kasir(kasir_login($pdo)));
}

function auth_password($pdo){
	$k = kasir_login($pdo);
	$lama = (string)ambil("password_lama", "");
	$baru = (string)ambil("password_baru", "");
	if(strlen($baru) < 8){
		throw new ApiError("Password baru minimal 8 karakter", 422);
	}
	$stmt = $pdo->prepare("SELECT password FROM tb_user WHERE id=?");
	$stmt->execute([$k["id"]]);
	if(!verify_password($lama, $stmt->fetchColumn())){
		throw new ApiError("Password lama tidak cocok", 422);
	}
	$pdo->prepare("UPDATE tb_user SET password=? WHERE id=?")->execute([hash_password($baru), $k["id"]]);
	// Token lain (perangkat lain) dicabut, token saat ini tetap berlaku
	$pdo->prepare("UPDATE tb_api_token SET revoked=1 WHERE id_user=? AND id<>?")->execute([$k["id"], $k["id_token"]]);
	kirim(null, "Password berhasil diganti");
}
?>
