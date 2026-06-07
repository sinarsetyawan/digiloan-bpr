<?php
    $rp = static fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');
    $d  = $detail ?? [];
    $ba = $batj ?? [];
    $tgl = static function (?string $v): string {
        if (empty($v)) return '—';
        $t = strtotime($v);
        return $t ? date('d-m-Y', $t) : esc($v);
    };
    $pct = static fn ($v) => number_format((float) $v, 2, ',', '.') . '%';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Berita Acara Taksasi Jaminan (Kendaraan) — <?= esc($pengajuan['no_aplikasi'] ?? '') ?></title>
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Times New Roman', serif; font-size: 12px; color: #111; margin: 0; padding: 24px 32px; }
    h1 { font-size: 16px; text-align: center; margin: 0 0 2px; text-transform: uppercase; }
    h2 { font-size: 12px; text-align: center; margin: 0 0 18px; font-weight: normal; }
    h3 { font-size: 12px; margin: 16px 0 6px; border-bottom: 1px solid #999; padding-bottom: 2px; text-transform: uppercase; }
    table { width: 100%; border-collapse: collapse; }
    .kv td { padding: 2px 4px; vertical-align: top; }
    .kv td.k { width: 220px; color: #333; }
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
        agunan berupa <strong>Kendaraan</strong> sehubungan dengan permohonan fasilitas kredit oleh
        <strong><?= esc($pengajuan['debitur_nama'] ?? '—') ?></strong>.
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

    <h3>2. Identitas Kendaraan</h3>
    <table class="kv">
        <tr><td class="k">Jenis / Merk / Tipe</td><td class="s">:</td><td><?= esc(trim(($d['jenis'] ?? '') . ' ' . ($d['merk'] ?? '') . ' ' . ($d['tipe'] ?? '') . ' ' . ($d['varian'] ?? ''))) ?: '—' ?></td></tr>
        <tr><td class="k">Tahun / Warna</td><td class="s">:</td><td><?= esc($d['tahun_pembuatan'] ?? '—') ?> / <?= esc($d['warna'] ?? '—') ?></td></tr>
        <tr><td class="k">No. Polisi</td><td class="s">:</td><td><?= esc($d['no_polisi'] ?? '—') ?></td></tr>
        <tr><td class="k">No. Rangka / No. Mesin</td><td class="s">:</td><td><?= esc($d['no_rangka'] ?? '—') ?> / <?= esc($d['no_mesin'] ?? '—') ?></td></tr>
        <tr><td class="k">Transmisi / Bahan Bakar</td><td class="s">:</td><td><?= esc($d['transmisi'] ?? '—') ?> / <?= esc($d['bahan_bakar'] ?? '—') ?></td></tr>
        <tr><td class="k">Kilometer</td><td class="s">:</td><td><?= number_format((int) ($d['kilometer'] ?? 0), 0, ',', '.') ?> km</td></tr>
        <tr><td class="k">Pemilik BPKB (Hub.)</td><td class="s">:</td><td><?= esc($d['nama_pemilik_bpkb'] ?? '—') ?> (<?= esc($d['hubungan_debitur'] ?? '—') ?>)</td></tr>
    </table>

    <h3>3. Eligibility &amp; Verifikasi Legal</h3>
    <table class="kv">
        <tr><td class="k">Usia saat Jatuh Tempo</td><td class="s">:</td><td><?= esc($d['usia_jatuh_tempo'] ?? 0) ?> tahun — <?= ((int)($d['eligible'] ?? 0) === 1) ? 'LOLOS' : 'TIDAK LAYAK' ?></td></tr>
        <tr><td class="k">Status Leasing / Blokir</td><td class="s">:</td><td><?= esc($d['status_leasing'] ?? '—') ?> / <?= esc($d['status_blokir'] ?? '—') ?></td></tr>
        <tr><td class="k">Cek Fisik Rangka / Mesin</td><td class="s">:</td><td><?= esc($d['cek_fisik_rangka'] ?? '—') ?> / <?= esc($d['cek_fisik_mesin'] ?? '—') ?></td></tr>
        <tr><td class="k">Keaslian BPKB</td><td class="s">:</td><td><?= esc($d['keaslian_bpkb'] ?? '—') ?></td></tr>
        <tr><td class="k">Status Legal</td><td class="s">:</td><td><strong><?= esc($d['status_legal'] ?? '—') ?></strong></td></tr>
    </table>

    <h3>4. Hasil Penilaian (Taksasi)</h3>
    <table class="num">
        <tr><td>Sumber Harga</td><td class="right"><?= esc($d['sumber_harga'] ?? '—') ?></td></tr>
        <tr><td>Harga Referensi</td><td class="right"><?= $rp($d['harga_referensi'] ?? 0) ?></td></tr>
        <tr><td>Total Penyesuaian</td><td class="right"><?= $pct(((float) ($d['total_penyesuaian'] ?? 0)) * 100) ?></td></tr>
        <tr class="total"><td>Nilai Pasar Wajar</td><td class="right"><?= $rp($d['nilai_pasar'] ?? 0) ?></td></tr>
        <tr><td>Haircut (% Likuidasi <?= $pct($d['persen_likuidasi'] ?? 0) ?>)</td><td class="right"><?= $pct($d['haircut'] ?? 0) ?></td></tr>
        <tr><td>Nilai Likuidasi</td><td class="right"><?= $rp($d['nilai_likuidasi'] ?? 0) ?></td></tr>
        <tr class="total"><td>Nilai Taksasi</td><td class="right"><?= $rp($d['nilai_taksasi'] ?? 0) ?></td></tr>
        <tr><td>Maksimal Plafond</td><td class="right"><?= $rp($d['maks_plafond'] ?? 0) ?></td></tr>
        <tr><td>Plafond Diajukan</td><td class="right"><?= $rp($pengajuan['plafond_diajukan'] ?? 0) ?></td></tr>
        <tr><td>Rasio LTV</td><td class="right"><?= $pct($d['rasio_ltv'] ?? 0) ?></td></tr>
        <tr class="total"><td>Status Agunan</td><td class="right"><?= esc($d['status_agunan'] ?? '—') ?></td></tr>
    </table>

    <h3>5. Pengikatan &amp; Asuransi</h3>
    <table class="kv">
        <tr><td class="k">No. Sertifikat Fidusia</td><td class="s">:</td><td><?= esc($d['no_sertifikat_fidusia'] ?? '—') ?> (<?= $tgl($d['tgl_fidusia'] ?? null) ?>)</td></tr>
        <tr><td class="k">Polis Asuransi</td><td class="s">:</td><td><?= esc($d['polis_asuransi'] ?? '—') ?> — <?= esc($d['jenis_asuransi'] ?? '—') ?> (s/d <?= $tgl($d['tgl_akhir_polis'] ?? null) ?>)</td></tr>
    </table>

    <h3>6. Asumsi &amp; Syarat Pembatasan</h3>
    <p style="white-space: pre-line;"><?= esc($ba['asumsi_syarat'] ?? '—') ?></p>

    <h3>7. Kesimpulan &amp; Rekomendasi</h3>
    <p style="white-space: pre-line;"><?= esc($ba['kesimpulan_rekomendasi'] ?? '—') ?></p>

    <table class="ttd">
        <tr>
            <td>Pelaksana / Analis<div class="sp"></div><strong><?= esc($ba['pelaksana_analis'] ?? '(....................)') ?></strong></td>
            <td>Mengetahui, Kepala Unit<div class="sp"></div><strong><?= esc($ba['kepala_unit'] ?? '(....................)') ?></strong></td>
        </tr>
    </table>
</body>
</html>
