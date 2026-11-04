<?php
// Data dan tabel cetak untuk laporan Penjualan, Pendapatan (per tipe), dan Kontrol Tagihan.
// Semua query memakai parameter terikat dan dibatasi ke mitra pengguna (admin: semua mitra).
require_once __DIR__.'/keuangan_cetak.php';

/** Klausa WHERE dasar penjualan lunas dalam periode, dibatasi mitra dan outlet filter */
function lap_where($f, &$param, $alias = "j"){
	$w = ["$alias.status = 1", "$alias.datecreated BETWEEN ? AND ?"];
	$param = [$f["dari"]." 00:00:00", $f["sampai"]." 23:59:59"];
	if(!empty($f["id_mitra"])){
		$w[] = "$alias.id_mitra = ?";
		$param[] = (int)$f["id_mitra"];
	}
	if(!empty($f["id_outlet"])){
		$w[] = "$alias.id_outlet = ?";
		$param[] = (int)$f["id_outlet"];
	}
	return implode(" AND ", $w);
}

/** Penjualan per produk. HPP memakai harga modal saat dijual (foto), cadangan harga modal produk saat ini. */
function lap_produk($pdo, $f){
	$w = lap_where($f, $param);
	$st = $pdo->prepare("SELECT p.id, p.tipe, COALESCE(k.nama, '') AS kategori, p.nama,
			SUM(d.qty) AS qty, SUM(d.qty * COALESCE(d.harga_modal, p.harga_modal, 0)) AS cost, SUM(d.subtotal) AS amount
		FROM tb_detail_penjualan d
		JOIN tb_penjualan j ON j.id = d.id_penjualan
		JOIN tb_produk p ON p.id = d.id_produk
		LEFT JOIN tb_kategori k ON k.id = p.id_kategori
		WHERE $w GROUP BY p.id, p.tipe, k.nama, p.nama ORDER BY amount DESC");
	$st->execute($param);
	return $st->fetchAll();
}

/** Diskon, pajak, dan service transaksi lunas dalam periode */
function lap_tambahan($pdo, $f){
	$w = lap_where($f, $param);
	$st = $pdo->prepare("SELECT COALESCE(SUM(j.diskon),0) AS diskon, COALESCE(SUM(j.pajak),0) AS pajak, COALESCE(SUM(j.service),0) AS service FROM tb_penjualan j WHERE $w");
	$st->execute($param);
	return $st->fetch();
}

/** Transaksi lunas dengan rincian nilai per tipe produk */
function lap_tagihan($pdo, $f){
	$w = lap_where($f, $param);
	$st = $pdo->prepare("SELECT j.id, j.kode, UPPER(TRIM(COALESCE(j.metode_bayar, ''))) AS metode, j.meja, j.cover, j.pajak, j.service, j.diskon,
			COALESCE(SUM(CASE WHEN p.tipe = 'FOOD' THEN d.subtotal END), 0) AS food,
			COALESCE(SUM(CASE WHEN p.tipe = 'BEVERAGE' THEN d.subtotal END), 0) AS beverage,
			COALESCE(SUM(CASE WHEN p.tipe NOT IN ('FOOD','BEVERAGE') OR p.tipe IS NULL THEN d.subtotal END), 0) AS other
		FROM tb_penjualan j
		LEFT JOIN tb_detail_penjualan d ON d.id_penjualan = j.id
		LEFT JOIN tb_produk p ON p.id = d.id_produk
		WHERE $w GROUP BY j.id, j.kode, j.metode_bayar, j.meja, j.cover, j.pajak, j.service, j.diskon
		ORDER BY metode, j.datecreated, j.id");
	$st->execute($param);
	return $st->fetchAll();
}

// ---------- tabel cetak ----------

function lap_n($n){
	return number_format((float)$n, 0, ',', '.');
}

/** Satu sel; $rata 'l'|'r'|'c', $lebar dalam persen */
function lap_sel($teks, $rata, $lebar, $gaya = "", $colspan = 1){
	$a = ["l" => "left", "r" => "right", "c" => "center"][$rata];
	return "<td".($colspan > 1 ? " colspan='$colspan'" : "")." style='width:{$lebar}%;border:1px solid #888;padding:4px 6px;text-align:$a;$gaya'>".keu_h($teks)."</td>";
}

/**
 * Tabel: $kolom = [[judul, rata, lebar%], ...]; $baris = [['sel' => [teks...], 'gaya' => css, 'span' => [indeks=>colspan]] | ['judul' => teks]]
 */
function lap_tabel($kolom, $baris, $lebar_px){
	$h = "<table cellspacing='0' cellpadding='0' style='width:{$lebar_px}px;font-size:11px;border-collapse:collapse'><thead><tr>";
	foreach($kolom as $k){
		$h .= lap_sel($k[0], $k[1] === "l" ? "l" : "c", $k[2], "background-color:#dee2e6;font-weight:bold");
	}
	$h .= "</tr></thead><tbody>";
	foreach($baris as $b){
		if(isset($b["judul"])){
			$h .= "<tr><td colspan='".count($kolom)."' style='width:100%;border:1px solid #888;padding:4px 6px;background-color:#f4f6f8;font-weight:bold'>".keu_h($b["judul"])."</td></tr>";
			continue;
		}
		$gaya = $b["gaya"] ?? "";
		$span = $b["span"] ?? [];
		$h .= "<tr>";
		$i = 0;
		foreach($b["sel"] as $idx => $teks){
			$cs = $span[$idx] ?? 1;
			$lb = 0;
			for($j = $i; $j < $i + $cs; $j++){ $lb += $kolom[$j][2]; }
			$rata = $kolom[min($i + $cs - 1, count($kolom) - 1)][1];
			if($cs > 1){ $rata = "l"; }
			$h .= lap_sel($teks, $idx > 0 && $cs === 1 ? $kolom[$i][1] : ($cs > 1 ? "l" : $kolom[$i][1]), $lb, $gaya, $cs);
			$i += $cs;
		}
		$h .= "</tr>";
	}
	return $h."</tbody></table>";
}

define('LAP_TOTAL', "font-weight:bold;background-color:#f4f6f8;");

/** Baris ringkasan diskon/pajak/service/total akhir; $span_kolom = jumlah kolom sebelum kolom nilai */
function lap_baris_akhir($amount, $t, $jumlah_kolom){
	$grand = $amount - $t["diskon"] + $t["pajak"] + $t["service"];
	$b = [];
	foreach([["Diskon", -$t["diskon"]], ["Pajak", $t["pajak"]], ["Service", $t["service"]]] as $r){
		$b[] = ["sel" => [$r[0], keu_rp_cetak($r[1])], "span" => [0 => $jumlah_kolom - 1], "gaya" => "font-weight:bold"];
	}
	$b[] = ["sel" => ["TOTAL AKHIR", keu_rp_cetak($grand)], "span" => [0 => $jumlah_kolom - 1], "gaya" => LAP_TOTAL];
	return $b;
}

/** Laporan pendapatan: ringkasan per tipe produk */
function lap_html_pendapatan($pdo, $f, $lebar){
	$tipe = [];
	foreach(lap_produk($pdo, $f) as $r){
		$k = trim((string)$r["tipe"]) === "" ? "LAIN-LAIN" : $r["tipe"];
		$tipe[$k] = $tipe[$k] ?? ["qty" => 0, "cost" => 0, "amount" => 0];
		$tipe[$k]["qty"] += $r["qty"];
		$tipe[$k]["cost"] += $r["cost"];
		$tipe[$k]["amount"] += $r["amount"];
	}
	uasort($tipe, function($a, $b){ return $b["amount"] <=> $a["amount"]; });
	$kolom = [["URAIAN", "l", 46], ["QTY", "r", 12], ["HPP", "r", 20], ["JUMLAH", "r", 22]];
	$baris = [];
	$q = $c = $a = 0;
	foreach($tipe as $nama => $v){
		$baris[] = ["sel" => [$nama, lap_n($v["qty"]), lap_n($v["cost"]), lap_n($v["amount"])]];
		$q += $v["qty"]; $c += $v["cost"]; $a += $v["amount"];
	}
	if(!$tipe){
		$baris[] = ["sel" => ["Tidak ada transaksi pada periode ini."], "span" => [0 => 4]];
	}
	$baris[] = ["sel" => ["TOTAL PENJUALAN", lap_n($q), lap_n($c), keu_rp_cetak($a)], "gaya" => LAP_TOTAL];
	$baris = array_merge($baris, lap_baris_akhir($a, lap_tambahan($pdo, $f), 4));
	return lap_tabel($kolom, $baris, $lebar);
}

/** Laporan penjualan: per produk, dikelompokkan Food / Beverage / Lain-lain */
function lap_html_penjualan($pdo, $f, $lebar){
	$grup = ["FOOD" => [], "BEVERAGE" => [], "LAIN-LAIN" => []];
	foreach(lap_produk($pdo, $f) as $r){
		$k = in_array($r["tipe"], ["FOOD", "BEVERAGE"], true) ? $r["tipe"] : "LAIN-LAIN";
		$grup[$k][] = $r;
	}
	$kolom = [["URAIAN", "l", 46], ["QTY", "r", 12], ["HPP", "r", 20], ["JUMLAH", "r", 22]];
	$baris = [];
	$q = $c = $a = 0;
	foreach($grup as $nama => $rows){
		$baris[] = ["judul" => $nama];
		$sq = $sc = $sa = 0;
		foreach($rows as $r){
			$uraian = trim($r["kategori"]) !== "" ? $r["kategori"]." - ".$r["nama"] : $r["nama"];
			$baris[] = ["sel" => [$uraian, lap_n($r["qty"]), lap_n($r["cost"]), lap_n($r["amount"])]];
			$sq += $r["qty"]; $sc += $r["cost"]; $sa += $r["amount"];
		}
		if(!$rows){
			$baris[] = ["sel" => ["Tidak ada transaksi."], "span" => [0 => 4], "gaya" => "color:#777"];
		}
		$baris[] = ["sel" => ["Subtotal ".$nama, lap_n($sq), lap_n($sc), lap_n($sa)], "gaya" => LAP_TOTAL];
		$q += $sq; $c += $sc; $a += $sa;
	}
	$baris[] = ["sel" => ["TOTAL PENJUALAN", lap_n($q), lap_n($c), keu_rp_cetak($a)], "gaya" => "font-weight:bold;background-color:#dee2e6;"];
	$baris = array_merge($baris, lap_baris_akhir($a, lap_tambahan($pdo, $f), 4));
	return lap_tabel($kolom, $baris, $lebar);
}

/** Laporan kontrol tagihan: transaksi lunas per metode bayar */
function lap_html_tagihan($pdo, $f, $lebar){
	$kolom = [["NO", "r", 4], ["KODE", "l", 21], ["MEJA", "l", 6], ["COVER", "r", 7], ["FOOD", "r", 9], ["BEVERAGE", "r", 10], ["LAIN", "r", 8], ["PAJAK", "r", 8], ["SERVICE", "r", 9], ["DISKON", "r", 8], ["JUMLAH", "r", 10]];
	$per = [];
	foreach(lap_tagihan($pdo, $f) as $r){
		$per[$r["metode"] !== "" ? $r["metode"] : "LAINNYA"][] = $r;
	}
	$baris = [];
	$G = array_fill_keys(["cover", "food", "beverage", "other", "pajak", "service", "diskon", "amount"], 0);
	foreach($per as $metode => $rows){
		$baris[] = ["judul" => $metode];
		$S = array_fill_keys(array_keys($G), 0);
		$no = 0;
		foreach($rows as $r){
			$no++;
			$amount = $r["food"] + $r["beverage"] + $r["other"] + $r["pajak"] + $r["service"] - $r["diskon"];
			$baris[] = ["sel" => [$no, $r["kode"], $r["meja"], $r["cover"], lap_n($r["food"]), lap_n($r["beverage"]), lap_n($r["other"]), lap_n($r["pajak"]), lap_n($r["service"]), lap_n($r["diskon"]), lap_n($amount)]];
			foreach(["cover", "food", "beverage", "other", "pajak", "service", "diskon"] as $k){ $S[$k] += $r[$k]; }
			$S["amount"] += $amount;
		}
		$baris[] = ["sel" => ["Subtotal ".$metode, $S["cover"], lap_n($S["food"]), lap_n($S["beverage"]), lap_n($S["other"]), lap_n($S["pajak"]), lap_n($S["service"]), lap_n($S["diskon"]), lap_n($S["amount"])], "span" => [0 => 3], "gaya" => LAP_TOTAL];
		foreach($G as $k => $_){ $G[$k] += $S[$k]; }
	}
	if(!$per){
		$baris[] = ["sel" => ["Tidak ada transaksi pada periode ini."], "span" => [0 => 11]];
	}
	$baris[] = ["sel" => ["TOTAL KESELURUHAN", $G["cover"], lap_n($G["food"]), lap_n($G["beverage"]), lap_n($G["other"]), lap_n($G["pajak"]), lap_n($G["service"]), lap_n($G["diskon"]), keu_rp_cetak($G["amount"])], "span" => [0 => 3], "gaya" => "font-weight:bold;background-color:#dee2e6;"];
	return lap_tabel($kolom, $baris, $lebar);
}
