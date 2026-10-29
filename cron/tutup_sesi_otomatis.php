<?php
// Jaring pengaman: menutup sesi kasir yang sudah melewati batas durasi (SESI_BATAS_JAM), untuk kasir yang
// tidak membuka aplikasi lagi. Dijalankan terjadwal lewat cron (CLI saja), contoh tiap 15 menit:
//   */15 * * * * www-data php /home/selstudio/dika/cron/tutup_sesi_otomatis.php >> /var/log/dika-sesi.log 2>&1
if(PHP_SAPI !== 'cli'){
	http_response_code(403);
	exit;
}
require __DIR__."/../config/configuration.php";
require __DIR__."/../config/batas_sesi.php";

$ditutup = tutup_sesi_melebihi_batas($pdo);
echo date('Y-m-d H:i:s')." batas ".SESI_BATAS_JAM." jam, sesi ditutup otomatis: ".count($ditutup)."\n";
foreach($ditutup as $s){
	echo "  #".$s["id"]." ".$s["kode"]." kasir ".$s["username"]." mulai ".$s["datestart"]." tutup ".$s["dateend"]."\n";
}
