<?php
    $rp = static fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');
    $d  = $detail ?? [];
    $b  = $detailBangunan ?? [];
    $ba = $batj ?? [];
    $tgl = static function (?string $v): string {
        if (empty($v)) return '—';
        $t = strtotime($v);
        return $t ? date('d-m-Y', $t) : esc($v);
    };
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Berita Acara Taksasi Jaminan — <?= esc($pengajuan['no_aplikasi'] ?? '') ?></title>
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Times New Roman', serif; font-size: 12px; color: #111; margin: 0; padding: 24px 32px; }
    h1 { font-size: 16px; text-align: center; margin: 0 0 2px; text-transform: uppercase; }
    h2 { font-size: 12px; text-align: center; margin: 0 0 18px; font-weight: normal; }
    h3 { font-size: 12px; margin: 16px 0 6px; border-bottom: 1px solid #999; padding-bottom: 2px; text-transform: uppercase; }
    table { width: 100%; border-collapse: collapse; }
    .kv td { padding: 2px 4px; vertical-align: top; }
    .kv td.k { width: 200px; color: #333; }
    .kv td.s { width: 12px; }
    .num { border: 1px solid #444; }
    .num td, .num th { border: 1px solid #444; padding: 4px 6px; }
    .num th { background: #f0f0f0; text-align: left; }
    .right { text-align: right; font-family: 'Courier New', monospace; }
    .total td { font-weight: bold; background: #fafafa; }
    .ttd { margin-top: 40px; width: 100%; }
    .ttd td { text-align: center; vertical-align: top; padding-top: 4px; }
    .ttd .sp { height: 60px; }
    .toolbar { text-align: center; margin-bottom: 16px; }
    .btn { font-family: sans-serif; font-size: 13px; padding: 8px 18px; background: #ea580c; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    @media print { .toolbar { display: none; } body { padding: 0; } }
</style>
</head>
<body>
    <div class="toolbar">
        <button class="btn" onclick="window.print()">🖨 Cetak / Simpan PDF</button>
    </div>

    <h1>Berita Acara Taksasi Jaminan</h1>
    <h2>
        <?= esc($pengajuan['nama_cabang'] ?? 'BPR') ?> &middot;
        No. Aplikasi: <?= esc($pengajuan['no_aplikasi'] ?? '—') ?>
    </h2>

    <p>
        Pada hari ini, <?= $tgl($ba['tanggal_ba'] ?? null) ?>, telah dilaksanakan penilaian (taksasi) atas
        agunan berupa <strong><?= esc($agunan['jenis_agunan']) ?></strong> sehubungan dengan permohonan
        fasilitas kredit oleh <strong><?= esc($pengajuan['debitur_nama'] ?? '—') ?></strong>.
    </p>

    <h3>1. Pelaksana &amp; Pemohon</h3>
    <table class="kv">
        <tr><td class="k">Pelaksana / Analis</td><td class="s">:</td><td><?= esc($ba['pelaksana_analis'] ?? '—') ?></td></tr>
        <tr><td class="k">Kepala Unit</td><td class="s">:</td><td><?= esc($ba['kepala_unit'] ?? '—') ?></td></tr>
        <tr><td class="k">Nama Pemohon</td><td class="s">:</td><td><?= esc($pengajuan['debitur_nama'] ?? '—') ?></td></tr>
        <tr><td class="k">Pendamping</td><td class="s">:</td><td><?= esc($ba['pendamping'] ?? '—') ?></td></tr>
        <tr><td class="k">Hubungan Pemilik Agunan</td><td class="s">:</td><td><?= esc($ba['hubungan_pemilik'] ?? '—') ?></td></tr>
        <tr><td class="k">Tujuan Fasilitas</td><td class="s">:</td><td><?= esc($ba['tujuan_fasilitas'] ?? '—') ?></td></tr>
        <tr><td class="k">No. / Tgl Surat Permohonan</td><td class="s">:</td><td><?= esc($ba['no_surat_permohonan'] ?? '—') ?> / <?= $tgl($ba['tgl_surat'] ?? null) ?></td></tr>
    </table>

    <h3>2. Bukti Kepemilikan (Sertifikat)</h3>
    <table class="num">
        <tr><th>No</th><th>Jenis</th><th>No. Sertifikat</th><th>Atas Nama</th><th>Terbit</th><th>Berakhir</th><th class="right">Luas (m²)</th></tr>
        <?php if (! empty($sertifikats)): foreach ($sertifikats as $idx => $s): ?>
        <tr>
            <td><?= $idx + 1 ?></td>
            <td><?= esc($s['jenis_sertifikat'] ?? '—') ?></td>
            <td><?= esc($s['no_sertifikat'] ?? '—') ?></td>
            <td><?= esc($s['nama_pemegang_hak'] ?? '—') ?></td>
            <td><?= $tgl($s['tanggal_sertifikat'] ?? null) ?></td>
            <td><?= $tgl($s['tgl_berakhir'] ?? null) ?></td>
            <td class="right"><?= number_format((float) ($s['luas_tanah'] ?? 0), 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" style="text-align:center;color:#777">Belum ada data sertifikat.</td></tr>
        <?php endif; ?>
    </table>

    <h3>3. Data Fisik Objek</h3>
    <table class="kv">
        <tr><td class="k">Alamat</td><td class="s">:</td><td>
            <?= esc(trim(($d['nama_jalan'] ?? '') . ', ' . ($d['kelurahan'] ?? '') . ', ' . ($d['kecamatan'] ?? '') . ', ' . ($d['kabupaten'] ?? '') . ', ' . ($d['provinsi'] ?? ''), ', ')) ?: '—' ?>
        </td></tr>
        <tr><td class="k">Luas Tanah</td><td class="s">:</td><td><?= number_format((float) ($d['luas_tanah'] ?? 0), 2, ',', '.') ?> m²</td></tr>
        <tr><td class="k">Luas Bangunan</td><td class="s">:</td><td><?= number_format((float) ($d['luas_bangunan'] ?? 0), 2, ',', '.') ?> m²</td></tr>
        <?php if (! empty($pbg)): ?>
        <tr><td class="k">No. PBG / Nama</td><td class="s">:</td><td><?= esc($pbg['no_pbg'] ?? '—') ?> / <?= esc($pbg['nama_di_pbg'] ?? '—') ?></td></tr>
        <?php endif; ?>
    </table>

    <h3>4. Hasil Penilaian (Taksasi)</h3>
    <table class="num">
        <tr><th>Komponen</th><th class="right">Luas (m²)</th><th class="right">Nilai Indikasi /m²</th><th class="right">Nilai Taksasi</th></tr>
        <tr>
            <td>Tanah</td>
            <td class="right"><?= number_format((float) ($d['luas_tanah'] ?? 0), 2, ',', '.') ?></td>
            <td class="right"><?= $rp($d['nilai_indikasi_tanah'] ?? 0) ?></td>
            <td class="right"><?= $rp($d['taksasi_tanah'] ?? 0) ?></td>
        </tr>
        <?php if ($agunan['jenis_agunan'] === 'Tanah & Bangunan'): ?>
        <tr>
            <td>Bangunan</td>
            <td class="right"><?= number_format((float) ($d['luas_bangunan'] ?? 0), 2, ',', '.') ?></td>
            <td class="right"><?= $rp($d['nilai_indikasi_bangunan'] ?? 0) ?></td>
            <td class="right"><?= $rp($d['taksasi_bangunan'] ?? 0) ?></td>
        </tr>
        <?php endif; ?>
        <tr class="total"><td colspan="3">Total Nilai Taksasi</td><td class="right"><?= $rp($d['total_nilai_taksasi'] ?? 0) ?></td></tr>
        <tr><td colspan="3">Maksimal Plafond (<?= number_format((float) ($d['persen_likuidasi'] ?? 0), 2, ',', '.') ?>% likuidasi)</td><td class="right"><?= $rp($d['maks_plafond'] ?? 0) ?></td></tr>
        <tr><td colspan="3">Plafond Diajukan</td><td class="right"><?= $rp($pengajuan['plafond_diajukan'] ?? 0) ?></td></tr>
        <tr><td colspan="3">Rasio LTV</td><td class="right"><?= number_format((float) ($d['rasio_ltv'] ?? 0), 2, ',', '.') ?>%</td></tr>
    </table>

    <h3>5. Asumsi &amp; Syarat Pembatasan</h3>
    <p style="white-space: pre-line;"><?= esc($ba['asumsi_syarat'] ?? '—') ?></p>

    <h3>6. Kesimpulan &amp; Rekomendasi</h3>
    <p style="white-space: pre-line;"><?= esc($ba['kesimpulan_rekomendasi'] ?? '—') ?></p>

    <table class="ttd">
        <tr>
            <td>Pelaksana / Analis<div class="sp"></div><strong><?= esc($ba['pelaksana_analis'] ?? '(....................)') ?></strong></td>
            <td>Mengetahui, Kepala Unit<div class="sp"></div><strong><?= esc($ba['kepala_unit'] ?? '(....................)') ?></strong></td>
        </tr>
    </table>
</body>
</html>
