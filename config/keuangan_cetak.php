<?php
// HTML laporan keuangan untuk PDF dan Excel (satu sumber dengan halaman web: lihat keuangan.php)
require_once __DIR__.'/keuangan.php';

function keu_h($t){
	return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8');
}

// Lebar tabel cetak (px) dipakai sama oleh kop dan isi supaya tepi kiri-kanan sejajar
const KEU_LEBAR_CETAK = 690;

/** Nominal untuk cetak: pengurang/negatif dalam kurung, mis. (Rp 2.000) */
function keu_rp_cetak($n){
	return ((float)$n < 0) ? "(".keu_rp(abs((float)$n)).")" : keu_rp($n);
}

function keu_baris_cetak($uraian, $nominal, $tebal = false, $indent = 0){
	$b = $tebal ? "font-weight:bold;" : "";
	$bg = $tebal ? "background-color:#f4f6f8;" : "";
	return "<tr><td style='width:70%;border:1px solid #888;padding:4px 6px;$bg$b".($indent ? "padding-left:".(6 + $indent)."px;" : "")."'>".keu_h($uraian)."</td>"
		."<td style='width:30%;border:1px solid #888;padding:4px 6px;text-align:right;$bg$b'>".($nominal === null ? "" : keu_h(keu_rp_cetak($nominal)))."</td></tr>";
}

function keu_baris_judul($teks){
	return "<tr><td colspan='2' style='width:100%;border:1px solid #888;padding:4px 6px;background-color:#dee2e6;font-weight:bold'>".keu_h($teks)."</td></tr>";
}

/** Berkas logo mitra yang aman dipakai di PDF (hanya gambar di app/foto_*), atau null */
function keu_berkas_logo($logo){
	$logo = trim((string)$logo);
	if($logo === "" || !preg_match('#^foto_[a-z]+/[^/\\\\]+\.(png|jpe?g|gif)$#i', $logo)){
		return null;
	}
	$dasar = realpath(dirname(__DIR__)."/app");
	$berkas = realpath($dasar."/".$logo);
	return ($berkas && $dasar && strpos($berkas, $dasar.DIRECTORY_SEPARATOR) === 0 && is_file($berkas)) ? $berkas : null;
}

/** Identitas mitra (dan outlet bila satu outlet dipilih) untuk kop laporan */
function keu_data_kop($pdo, $f){
	$d = ["nama" => "DIKA - Digital Kasir", "alamat" => "", "kontak" => "", "logo" => null, "outlet" => ""];
	if(!empty($f["id_mitra"])){
		$st = $pdo->prepare("SELECT nama, alamat, hp, email, logo FROM tb_mitra WHERE id = ?");
		$st->execute([(int)$f["id_mitra"]]);
		if($m = $st->fetch()){
			$d["nama"] = (string)$m["nama"];
			$d["alamat"] = (string)$m["alamat"];
			$k = [];
			if(trim((string)$m["hp"]) !== ""){ $k[] = "Telp: ".$m["hp"]; }
			if(trim((string)$m["email"]) !== ""){ $k[] = $m["email"]; }
			$d["kontak"] = implode("  |  ", $k);
			$d["logo"] = keu_berkas_logo($m["logo"]);
		}
	}else{
		$d["nama"] = "Semua Mitra";
	}
	if(!empty($f["id_outlet"])){
		$st = $pdo->prepare("SELECT nama, alamat, hp FROM tb_outlet WHERE id = ?");
		$st->execute([(int)$f["id_outlet"]]);
		if($o = $st->fetch()){
			$d["outlet"] = "Outlet: ".$o["nama"].(trim((string)$o["alamat"]) !== "" ? " - ".$o["alamat"] : "").(trim((string)$o["hp"]) !== "" ? " (".$o["hp"].")" : "");
		}
	}else{
		$d["outlet"] = "Semua outlet";
	}
	return $d;
}

/** Kop laporan: logo + identitas mitra, lalu judul dan periode; selebar tabel isi */
function keu_html_kop($pdo, $f, $judul, $periode, $w = KEU_LEBAR_CETAK){
	$d = keu_data_kop($pdo, $f);
	$logo = $d["logo"] ? "<img src='".keu_h($d["logo"])."' style='height:60px'>" : "";
	$kiri = $d["logo"] ? "<td style='width:16%;padding:6px 8px;text-align:center;vertical-align:middle'>$logo</td>" : "";
	$lebar_kanan = $d["logo"] ? "84%" : "100%";
	$teks = "<b style='font-size:16px'>".keu_h($d["nama"])."</b>";
	if($d["alamat"] !== ""){ $teks .= "<br/>".keu_h($d["alamat"]); }
	if($d["kontak"] !== ""){ $teks .= "<br/>".keu_h($d["kontak"]); }
	if($d["outlet"] !== ""){ $teks .= "<br/><i>".keu_h($d["outlet"])."</i>"; }
	return "<table cellspacing='0' cellpadding='0' style='width:{$w}px;font-size:11px;border-collapse:collapse'>"
		."<tr>$kiri<td style='width:$lebar_kanan;padding:6px 8px;vertical-align:middle'>$teks</td></tr></table>"
		."<table cellspacing='0' cellpadding='0' style='width:{$w}px;font-size:12px;border-collapse:collapse'><tr>"
		."<td style='width:100%;border-top:2px solid #333;border-bottom:1px solid #888;padding:6px;text-align:center'><b style='font-size:14px'>".keu_h($judul)."</b><br/>Periode: ".keu_h($periode)."</td></tr></table>";
}

/** Footer tiap halaman: identitas DIKA, waktu cetak, nomor halaman */
function keu_html_footer($nama_pengguna, $w = KEU_LEBAR_CETAK){
	return "<page_footer><table cellspacing='0' cellpadding='0' style='width:{$w}px;margin-left:25px;font-size:9px;color:#555;border-collapse:collapse'><tr>"
		."<td style='width:55%;border-top:1px solid #888;padding-top:4px'><b>DIKA - Digital Kasir</b> | dika.siivais.com</td>"
		."<td style='width:45%;border-top:1px solid #888;padding-top:4px;text-align:right'>Dicetak ".date("d/m/Y H:i")." oleh ".keu_h($nama_pengguna)." | Hal. [[page_cu]]/[[page_nb]]</td></tr></table></page_footer>";
}

/** Tabel laporan: $jenis 'lr' (laba rugi) atau 'ak' (arus kas) */
function keu_html_laporan($pdo, $f, $jenis){
	$h = "<table cellspacing='0' cellpadding='0' style='width:".KEU_LEBAR_CETAK."px;font-size:12px;border-collapse:collapse'>";
	if($jenis === 'ak'){
		$ak = keu_arus_kas($pdo, $f);
		$h .= keu_baris_cetak("SALDO AWAL", $ak['saldo_awal'], true);
		$h .= keu_baris_judul("KAS MASUK");
		foreach($ak['masuk'] as $jn => $baris){
			$h .= keu_baris_cetak(KEU_JENIS_AKUN[$jn] ?? $jn, null, true, 10);
			foreach($baris as $r){
				$h .= keu_baris_cetak($r['nama'], $r['total'], false, 25);
			}
		}
		$h .= keu_baris_cetak("Total Kas Masuk", $ak['total_masuk'], true);
		$h .= keu_baris_judul("KAS KELUAR");
		foreach($ak['keluar'] as $jn => $baris){
			$h .= keu_baris_cetak(KEU_JENIS_AKUN[$jn] ?? $jn, null, true, 10);
			foreach($baris as $r){
				$h .= keu_baris_cetak($r['nama'], $r['total'], false, 25);
			}
		}
		$h .= keu_baris_cetak("Total Kas Keluar", $ak['total_keluar'], true);
		$h .= keu_baris_cetak("Kenaikan (penurunan) kas", $ak['total_masuk'] - $ak['total_keluar'], true);
		$h .= keu_baris_cetak("SALDO AKHIR", $ak['saldo_akhir'], true);
	}else{
		$lr = keu_laba_rugi($pdo, $f);
		$h .= keu_baris_judul("PENDAPATAN");
		foreach($lr['pendapatan'] as $r){
			$h .= keu_baris_cetak($r['nama'], $r['total'], false, 20);
		}
		$h .= keu_baris_cetak("Total Pendapatan", $lr['total_pendapatan'], true);
		$h .= keu_baris_cetak("HARGA POKOK PENJUALAN (HPP)", -$lr['hpp'], true);
		$h .= keu_baris_cetak("LABA KOTOR", $lr['laba_kotor'], true);
		$h .= keu_baris_judul("BIAYA OPERASIONAL");
		foreach($lr['biaya'] as $r){
			$h .= keu_baris_cetak($r['nama'], $r['total'], false, 20);
		}
		$h .= keu_baris_cetak("Total Biaya Operasional", -$lr['total_biaya'], true);
		$h .= keu_baris_cetak("LABA BERSIH", $lr['laba_bersih'], true);
	}
	return $h."</table>";
}

/** Tabel jurnal kas rinci */
function keu_html_detail($pdo, $f){
	$h = "<table cellspacing='0' style='font-size:11px;border-collapse:collapse'><tr style='background-color:#dee2e6;font-weight:bold'>";
	foreach(['Tanggal' => 70, 'Tipe' => 70, 'Akun' => 100, 'Outlet' => 90, 'Metode' => 60, 'Keterangan' => 190, 'Nominal' => 80] as $judul => $lebar){
		$h .= "<td style='border:1px solid #888;padding:3px 4px;width:{$lebar}px'>$judul</td>";
	}
	$h .= "</tr>";
	foreach(keu_detail_kas($pdo, $f) as $r){
		$h .= "<tr>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['tanggal'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['tipe'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['akun'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['outlet'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['metode'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px'>".keu_h($r['keterangan'])."</td>"
			."<td style='border:1px solid #888;padding:2px 4px;text-align:right'>".keu_h(number_format((float)$r['nominal'], 0, ',', '.'))."</td></tr>";
	}
	return $h."</table>";
}

/** Lebar tabel (px) menurut orientasi kertas: P = tegak, L = mendatar */
function keu_lebar_kertas($orientasi){
	return $orientasi === 'L' ? 1060 : KEU_LEBAR_CETAK;
}

/**
 * Cetak PDF laporan dengan tata letak seragam: kop mitra berlogo, judul + periode, isi, footer DIKA.
 * $isi = HTML tabel (selebar keu_lebar_kertas). Berakhir dengan mengirim PDF ke browser.
 */
function keu_cetak_pdf($pdo, $f, $judul, $isi, $nama_berkas, $nama_pengguna, $orientasi = 'P'){
	require_once __DIR__.'/tanggal.php';
	require_once dirname(__DIR__).'/vendor/autoload.php';
	$w = keu_lebar_kertas($orientasi);
	$periode = strtoupper(get_tanggal(date_create($f["dari"])))." - ".strtoupper(get_tanggal(date_create($f["sampai"])));
	$konten = "<page backtop='0mm' backbottom='12mm'>".keu_html_footer($nama_pengguna, $w)
		."<div style='margin-left:25px'>".keu_html_kop($pdo, $f, $judul, $periode, $w)."<br/>".$isi."</div></page>";
	try{
		$pdf = new \Spipu\Html2Pdf\Html2Pdf($orientasi, 'F4', 'en', true, 'UTF-8', array(10, 10, 10, 10));
		$pdf->setDefaultFont('arial');
		$er = error_reporting(error_reporting() & ~E_WARNING); // libpng memberi peringatan profil warna pada sebagian logo; jangan tercetak di dalam PDF
		$pdf->writeHTML($konten);
		error_reporting($er);
		$pdf->Output($nama_berkas);
	}catch(Exception $e){
		error_log("pdf laporan: ".$e->getMessage());
		echo "Gagal membuat PDF.";
	}
}

/** Ubah teks sel berformat Indonesia ("Rp 4.000", "(Rp 2.000)", "1.650.000") menjadi angka; null bila bukan angka */
function keu_angka_dari_teks($t){
	$t = trim((string)$t);
	if(preg_match('/^\((?:Rp )?(\d{1,3}(?:\.\d{3})*|\d+)\)$/', $t, $m)){
		return [-(float)str_replace('.', '', $m[1]), 'rp'];
	}
	if(preg_match('/^(-)?Rp (\d{1,3}(?:\.\d{3})*|\d+)$/', $t, $m)){
		return [($m[1] === '-' ? -1 : 1) * (float)str_replace('.', '', $m[2]), 'rp'];
	}
	if(preg_match('/^(\d{1,3}(?:\.\d{3})+|\d+)$/', $t, $m)){
		return [(float)str_replace('.', '', $m[1]), 'n'];
	}
	return null;
}

/**
 * Ekspor Excel (.xlsx sungguhan) dengan susunan sama seperti PDF: logo dan identitas mitra, judul, periode,
 * tabel isi (angka sebagai angka, bisa dijumlahkan), lalu baris identitas DIKA.
 * $isi = HTML tabel yang sama dengan PDF.
 */
function keu_cetak_xls($pdo, $f, $judul, $isi, $nama_berkas, $nama_pengguna, $orientasi = 'P'){
	require_once __DIR__.'/tanggal.php';
	require_once dirname(__DIR__).'/vendor/autoload.php';
	$periode = strtoupper(get_tanggal(date_create($f["dari"])))." - ".strtoupper(get_tanggal(date_create($f["sampai"])));
	$d = keu_data_kop($pdo, $f);
	$er = error_reporting(error_reporting() & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);
	try{
		// semua isi dibaca sebagai teks dulu ("968.000" jangan dibaca 968); angka dikonversi sendiri di bawah
		\PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\StringValueBinder());
		$reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
		$ss = $reader->loadFromString("<html><head><meta charset='utf-8'></head><body>".$isi."</body></html>");
		$sh = $ss->getActiveSheet();
		\PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder());
		$kolom_akhir = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($sh->getHighestColumn());
		$baris_akhir = $sh->getHighestRow();
		$styleDasar = $ss->getDefaultStyle()->getFont();
		$styleDasar->setName('Arial')->setSize(10);

		// angka sebagai angka (sel rata kanan yang berisi nominal)
		$merge = [];
		foreach($sh->getMergeCells() as $rg){
			$merge[] = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::rangeBoundaries($rg);
		}
		$lebar = array_fill(1, $kolom_akhir, 8);
		for($r = 1; $r <= $baris_akhir; $r++){
			for($c = 1; $c <= $kolom_akhir; $c++){
				$sel = $sh->getCell([$c, $r]);
				$teks = (string)$sel->getValue();
				$digabung = false;
				foreach($merge as $mb){
					if($c >= $mb[0][0] && $c <= $mb[1][0] && $r >= $mb[0][1] && $r <= $mb[1][1]){ $digabung = true; break; }
				}
				if($teks === ''){ continue; }
				$rata = $sel->getStyle()->getAlignment()->getHorizontal();
				$panjang = mb_strlen($teks);
				if($rata === 'right' && ($ang = keu_angka_dari_teks($teks)) !== null){
					$sel->setValueExplicit($ang[0], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
					$sel->getStyle()->getNumberFormat()->setFormatCode($ang[1] === 'rp' ? '"Rp "#,##0;("Rp "#,##0)' : '#,##0');
					$panjang = strlen(number_format(abs($ang[0]), 0)) + ($ang[1] === 'rp' ? 5 : 1);
				}
				if(!$digabung){
					$lebar[$c] = max($lebar[$c], $panjang);
				}
			}
		}
		// tepi tipis di seluruh tabel
		$rentang = "A1:".\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($kolom_akhir).$baris_akhir;
		$sh->getStyle($rentang)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('888888');
		$sh->getStyle($rentang)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		for($c = 1; $c <= $kolom_akhir; $c++){
			$sh->getColumnDimensionByColumn($c)->setWidth(min(60, max(10, $lebar[$c] * 1.15 + 2)));
		}

		// kop di atas tabel
		$teks_kop = [[$d["nama"], 14, true]];
		foreach([$d["alamat"], $d["kontak"], $d["outlet"]] as $t){
			if($t !== ""){ $teks_kop[] = [$t, 10, false]; }
		}
		$teks_kop[] = ["", 10, false];
		$teks_kop[] = [$judul, 13, true];
		$teks_kop[] = ["Periode: ".$periode, 10, false];
		$teks_kop[] = ["", 10, false];
		$baris_logo = $d["logo"] ? 4 : 0;
		$tambah = $baris_logo + count($teks_kop);
		$sh->insertNewRowBefore(1, $tambah);
		$r = $baris_logo + 1;
		foreach($teks_kop as $k){
			if($k[0] !== ""){
				$sel = $sh->getCell([1, $r]);
				$sel->setValueExplicit($k[0], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
				$sel->getStyle()->getFont()->setSize($k[1])->setBold($k[2]); $sel->getStyle()->getAlignment()->setWrapText(false)->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
				$sel->getStyle()->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE);
			}
			$r++;
		}
		if($d["logo"]){
			$logo = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
			$logo->setName('Logo')->setPath($d["logo"])->setHeight(60)->setCoordinates('A1')->setOffsetX(2)->setOffsetY(2)->setWorksheet($sh);
		}
		// footer
		$rf = $baris_akhir + $tambah + 2;
		$sel = $sh->getCell([1, $rf]);
		$sel->setValueExplicit("DIKA - Digital Kasir | dika.siivais.com | Dicetak ".date("d/m/Y H:i")." oleh ".$nama_pengguna, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
		$sel->getStyle()->getFont()->setSize(8)->setItalic(true)->getColor()->setRGB('555555');

		// halaman cetak
		$sh->getPageSetup()->setOrientation($orientasi === 'L' ? \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE : \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT)
			->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)->setFitToWidth(1)->setFitToHeight(0);
		$sh->setShowGridlines(false);
		$sh->getPageSetup()->setHorizontalCentered(true);
		$sh->setTitle(mb_substr(str_replace(["\\", '/', '?', '*', '[', ']', ':'], '', $judul), 0, 31));
		$ss->getProperties()->setCreator('DIKA - Digital Kasir')->setTitle($judul);

		while(ob_get_level() > 0){ ob_end_clean(); }
		header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
		header("Content-Disposition: attachment; filename=\"".preg_replace('/[\r\n\"]/', "", $nama_berkas)."\"");
		header("Cache-Control: max-age=0");
		$w = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($ss);
		$w->save('php://output');
	}catch(Throwable $e){
		error_log("xlsx laporan: ".$e->getMessage()." @".$e->getFile().":".$e->getLine());
		echo "Gagal membuat Excel.";
	}
	error_reporting($er);
}

function keu_judul_laporan($jenis){
	return $jenis === 'ak' ? "LAPORAN ARUS KAS" : "LAPORAN LABA RUGI";
}
?>
