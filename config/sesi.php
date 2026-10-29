<?php
// Ringkasan keuangan satu sesi kasir, dihitung di database (bukan dari form atau penjumlahan di browser).
// Hanya transaksi LUNAS (status 1) yang dihitung sebagai pendapatan; tagihan yang masih disimpan (status 2)
// dan draft (status 0) dilaporkan terpisah dan tidak masuk jurnal.
function ringkasan_sesi($pdo, $id_sesi){
	$stmt = $pdo->prepare("SELECT p.status, COUNT(*) AS n,
		COALESCE(SUM(COALESCE(t.sub, 0) - p.diskon + p.pajak + p.service), 0) AS total
		FROM tb_penjualan p
		LEFT JOIN (SELECT d.id_penjualan, SUM(d.subtotal) AS sub
			FROM tb_detail_penjualan d JOIN tb_penjualan q ON q.id = d.id_penjualan
			WHERE q.id_sesi = ? GROUP BY d.id_penjualan) t ON t.id_penjualan = p.id
		WHERE p.id_sesi = ? GROUP BY p.status");
	$stmt->execute([$id_sesi, $id_sesi]);
	$hasil = ['lunas_n' => 0, 'lunas_total' => 0, 'simpan_n' => 0, 'simpan_total' => 0, 'draft_n' => 0];
	foreach($stmt as $r){
		if((int)$r["status"] === 1){
			$hasil['lunas_n'] = (int)$r["n"];
			$hasil['lunas_total'] = $r["total"] + 0;
		}else if((int)$r["status"] === 2){
			$hasil['simpan_n'] = (int)$r["n"];
			$hasil['simpan_total'] = $r["total"] + 0;
		}else if((int)$r["status"] === 0){
			$hasil['draft_n'] = (int)$r["n"];
		}
	}
	return $hasil;
}
?>
