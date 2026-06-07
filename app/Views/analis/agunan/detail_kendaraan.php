<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
    $readonly = in_array(session('role'), ['sales', 'pimpinan'], true)
        || ! in_array($pengajuan['status'], ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND'], true);
    $det = $detail ?? [];
    $ba  = $batj  ?? [];

    $usiaMaxMobil = (int) ($param['usia_max_mobil']['param_value'] ?? 15);
    $usiaMaxMotor = (int) ($param['usia_max_motor']['param_value'] ?? 8);
    $ltvMax       = (float) ($param['ltv_max']['param_value'] ?? 80);

    // Opsi kondisi survey (§6) & penyesuaian (§8)
    $optBody     = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Rusak Berat'];
    $optMesin    = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Rusak Berat'];
    $optBan      = ['Baru', 'Baik', 'Cukup', 'Tipis', 'Harus Diganti'];
    $optInterior = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Rusak'];
    $optDokumen  = ['Lengkap', 'Pajak Mati < 1 Tahun', 'Pajak Mati > 1 Tahun', 'STNK Bermasalah', 'BPKB Bermasalah'];

    $sel = function ($cur, $val) { return ((string) $cur === (string) $val) ? 'selected' : ''; };

    $jenisDokumen = [
        'bpkb' => 'BPKB', 'stnk' => 'STNK', 'ktp' => 'KTP Pemilik', 'faktur' => 'Faktur',
        'pajak' => 'Notice/Bukti Pajak', 'kwitansi' => 'Kwitansi / BBN', 'polis' => 'Polis Asuransi',
        'foto_depan' => 'Foto Depan', 'foto_belakang' => 'Foto Belakang', 'foto_kanan' => 'Foto Kanan',
        'foto_kiri' => 'Foto Kiri', 'foto_dashboard' => 'Foto Dashboard', 'foto_odometer' => 'Foto Odometer',
        'foto_mesin' => 'Foto No. Mesin', 'foto_rangka' => 'Foto No. Rangka', 'lainnya' => 'Lainnya',
    ];
?>
<div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-5">

    <a href="<?= base_url('analis/agunan/' . hid_encode((int)$agunan['pengajuan_id'])) ?>" class="text-sm text-gray-500 hover:text-primary-600">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar Agunan
    </a>

    <?php if ($readonly): ?>
    <div class="text-xs text-amber-700 bg-amber-50 border border-amber-200 px-3 py-2 rounded-lg">
        <i class="fa-solid fa-lock mr-1"></i> Mode lihat saja — data agunan tidak dapat diubah.
    </div>
    <?php endif; ?>

    <!-- Tab nav (di luar form agar bisa mengontrol panel Dokumen yang punya form sendiri) -->
    <div class="flex flex-wrap gap-1 border-b border-gray-200">
        <button type="button" class="tab-btn tab-active" data-tab="identitas">Identitas &amp; Eligibility</button>
        <button type="button" class="tab-btn" data-tab="kepemilikan">Kepemilikan</button>
        <button type="button" class="tab-btn" data-tab="survey">Survey &amp; Verifikasi</button>
        <button type="button" class="tab-btn" data-tab="taksasi">Taksasi</button>
        <button type="button" class="tab-btn" data-tab="dokumen">Dokumen &amp; Foto</button>
        <button type="button" class="tab-btn" data-tab="batj">Berita Acara</button>
    </div>

    <form action="<?= base_url('analis/agunan/kendaraan/store/' . hid_encode((int)$agunan['id'])) ?>" method="post" id="formKendaraan">
        <?= csrf_field() ?>
        <fieldset style="display:contents"<?= $readonly ? ' disabled' : '' ?>>

        <!-- ════════════ PANEL IDENTITAS & ELIGIBILITY ════════════ -->
        <div class="tab-panel space-y-5" data-panel="identitas">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Identitas Kendaraan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="lbl">Jenis Kendaraan</label>
                    <select name="jenis" id="jenis" class="ipt bg-white calc-elig">
                        <option value="">— Pilih —</option>
                        <option value="Mobil" <?= $sel($det['jenis'] ?? '', 'Mobil') ?>>Mobil</option>
                        <option value="Motor" <?= $sel($det['jenis'] ?? '', 'Motor') ?>>Motor</option>
                    </select>
                </div>
                <div><label class="lbl">Merk</label><input type="text" name="merk" value="<?= esc($det['merk'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Tipe</label><input type="text" name="tipe" value="<?= esc($det['tipe'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Varian</label><input type="text" name="varian" value="<?= esc($det['varian'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Tahun Pembuatan</label><input type="number" name="tahun_pembuatan" id="tahunPembuatan" value="<?= esc($det['tahun_pembuatan'] ?? '') ?>" placeholder="cth 2018" class="ipt calc-elig"></div>
                <div><label class="lbl">Warna</label><input type="text" name="warna" value="<?= esc($det['warna'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Nomor Polisi</label><input type="text" name="no_polisi" value="<?= esc($det['no_polisi'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Nomor Rangka (VIN)</label><input type="text" name="no_rangka" value="<?= esc($det['no_rangka'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Nomor Mesin</label><input type="text" name="no_mesin" value="<?= esc($det['no_mesin'] ?? '') ?>" class="ipt"></div>
                <div>
                    <label class="lbl">Transmisi</label>
                    <select name="transmisi" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Manual', 'Automatic'] as $t): ?>
                        <option value="<?= $t ?>" <?= $sel($det['transmisi'] ?? '', $t) ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Bahan Bakar</label>
                    <select name="bahan_bakar" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Bensin', 'Solar', 'Listrik'] as $bb): ?>
                        <option value="<?= $bb ?>" <?= $sel($det['bahan_bakar'] ?? '', $bb) ?>><?= $bb ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label class="lbl">Kilometer (Odometer)</label><input type="number" name="kilometer" value="<?= esc($det['kilometer'] ?? 0) ?>" min="0" class="ipt"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Eligibility — Batas Usia Kendaraan</h3>
            <p class="text-xs text-gray-500">Usia dihitung pada saat kredit jatuh tempo. Batas: Mobil ≤ <?= $usiaMaxMobil ?> th, Motor ≤ <?= $usiaMaxMotor ?> th.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div><label class="lbl">Tahun Jatuh Tempo Kredit</label><input type="number" name="tahun_jatuh_tempo" id="tahunJatuhTempo" value="<?= esc($det['tahun_jatuh_tempo'] ?? '') ?>" placeholder="cth 2030" class="ipt calc-elig"></div>
                <div><label class="lbl">Usia saat Jatuh Tempo (th)</label><input type="text" id="usiaJatuhTempo" readonly value="<?= esc($det['usia_jatuh_tempo'] ?? 0) ?>" class="ipt bg-gray-50 font-mono"></div>
                <div>
                    <label class="lbl">Status Eligibility</label>
                    <div id="eligBadge" class="px-3 py-2 rounded-lg text-sm font-semibold text-center bg-gray-100 text-gray-500">—</div>
                </div>
            </div>
        </div>
        </div><!-- /panel identitas -->

        <!-- ════════════ PANEL KEPEMILIKAN ════════════ -->
        <div class="tab-panel space-y-5 hidden" data-panel="kepemilikan">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Informasi Kepemilikan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="lbl">Nama Pemilik BPKB</label><input type="text" name="nama_pemilik_bpkb" value="<?= esc($det['nama_pemilik_bpkb'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">NIK Pemilik</label><input type="text" name="nik_pemilik" value="<?= esc($det['nik_pemilik'] ?? '') ?>" class="ipt"></div>
                <div>
                    <label class="lbl">Hubungan dengan Debitur</label>
                    <select name="hubungan_debitur" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Sendiri', 'Suami/Istri', 'Orang Tua', 'Saudara', 'Lainnya'] as $h): ?>
                        <option value="<?= $h ?>" <?= $sel($det['hubungan_debitur'] ?? '', $h) ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-2"><label class="lbl">Alamat Pemilik</label><textarea name="alamat_pemilik" rows="2" class="ipt"><?= esc($det['alamat_pemilik'] ?? '') ?></textarea></div>
            </div>
            <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 px-3 py-2 rounded-lg">
                <i class="fa-solid fa-circle-info mr-1"></i> Jika Nama Pemilik BPKB ≠ Debitur, wajib melampirkan dokumen pengalihan (kwitansi/BBN blanko bermaterai &amp; surat kuasa) agar pengikatan fidusia sah.
            </p>
        </div>
        </div><!-- /panel kepemilikan -->

        <!-- ════════════ PANEL SURVEY & VERIFIKASI ════════════ -->
        <div class="tab-panel space-y-5 hidden" data-panel="survey">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Survey Kondisi Kendaraan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="lbl">Kondisi Body</label>
                    <select name="kondisi_body" class="ipt bg-white calc-taksasi">
                        <option value="">— Pilih —</option>
                        <?php foreach ($optBody as $o): ?><option value="<?= $o ?>" <?= $sel($det['kondisi_body'] ?? '', $o) ?>><?= $o ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Kondisi Mesin</label>
                    <select name="kondisi_mesin" class="ipt bg-white calc-taksasi">
                        <option value="">— Pilih —</option>
                        <?php foreach ($optMesin as $o): ?><option value="<?= $o ?>" <?= $sel($det['kondisi_mesin'] ?? '', $o) ?>><?= $o ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Kondisi Ban</label>
                    <select name="kondisi_ban" class="ipt bg-white calc-taksasi">
                        <option value="">— Pilih —</option>
                        <?php foreach ($optBan as $o): ?><option value="<?= $o ?>" <?= $sel($det['kondisi_ban'] ?? '', $o) ?>><?= $o ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Kondisi Interior</label>
                    <select name="kondisi_interior" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach ($optInterior as $o): ?><option value="<?= $o ?>" <?= $sel($det['kondisi_interior'] ?? '', $o) ?>><?= $o ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Kondisi Dokumen</label>
                    <select name="kondisi_dokumen" class="ipt bg-white calc-taksasi">
                        <option value="">— Pilih —</option>
                        <?php foreach ($optDokumen as $o): ?><option value="<?= $o ?>" <?= $sel($det['kondisi_dokumen'] ?? '', $o) ?>><?= $o ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-3"><label class="lbl">Catatan Survey</label><textarea name="catatan_survey" rows="2" class="ipt"><?= esc($det['catatan_survey'] ?? '') ?></textarea></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Verifikasi Legal (Knockout)</h3>
            <p class="text-xs text-gray-500">Salah satu hasil di bawah ini yang tidak terpenuhi → agunan TIDAK LAYAK.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="lbl">Status Pembiayaan / Leasing</label>
                    <select name="status_leasing" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Bebas" <?= $sel($det['status_leasing'] ?? '', 'Bebas') ?>>Bebas</option>
                        <option value="Masih dalam pembiayaan" <?= $sel($det['status_leasing'] ?? '', 'Masih dalam pembiayaan') ?>>Masih dalam pembiayaan</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Status Blokir</label>
                    <select name="status_blokir" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Tidak diblokir" <?= $sel($det['status_blokir'] ?? '', 'Tidak diblokir') ?>>Tidak diblokir</option>
                        <option value="Diblokir" <?= $sel($det['status_blokir'] ?? '', 'Diblokir') ?>>Diblokir</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Cek Fisik No. Rangka</label>
                    <select name="cek_fisik_rangka" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Sesuai" <?= $sel($det['cek_fisik_rangka'] ?? '', 'Sesuai') ?>>Sesuai BPKB &amp; STNK</option>
                        <option value="Tidak sesuai" <?= $sel($det['cek_fisik_rangka'] ?? '', 'Tidak sesuai') ?>>Tidak sesuai</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Cek Fisik No. Mesin</label>
                    <select name="cek_fisik_mesin" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Sesuai" <?= $sel($det['cek_fisik_mesin'] ?? '', 'Sesuai') ?>>Sesuai BPKB &amp; STNK</option>
                        <option value="Tidak sesuai" <?= $sel($det['cek_fisik_mesin'] ?? '', 'Tidak sesuai') ?>>Tidak sesuai</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Keaslian BPKB</label>
                    <select name="keaslian_bpkb" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Asli" <?= $sel($det['keaslian_bpkb'] ?? '', 'Asli') ?>>Asli</option>
                        <option value="Diragukan" <?= $sel($det['keaslian_bpkb'] ?? '', 'Diragukan') ?>>Diragukan</option>
                        <option value="Palsu" <?= $sel($det['keaslian_bpkb'] ?? '', 'Palsu') ?>>Palsu</option>
                    </select>
                </div>
                <div>
                    <label class="lbl">Kesesuaian Nama vs Debitur</label>
                    <select name="nama_sesuai_debitur" class="ipt bg-white calc-legal">
                        <option value="">— Pilih —</option>
                        <option value="Sama" <?= $sel($det['nama_sesuai_debitur'] ?? '', 'Sama') ?>>Sama</option>
                        <option value="Beda - dokumen lengkap" <?= $sel($det['nama_sesuai_debitur'] ?? '', 'Beda - dokumen lengkap') ?>>Beda - dokumen lengkap</option>
                        <option value="Beda - dokumen tidak lengkap" <?= $sel($det['nama_sesuai_debitur'] ?? '', 'Beda - dokumen tidak lengkap') ?>>Beda - dokumen tidak lengkap</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="lbl">Status Legal</label>
                    <div id="legalBadge" class="px-3 py-2 rounded-lg text-sm font-semibold text-center bg-gray-100 text-gray-500">—</div>
                </div>
            </div>
        </div>
        </div><!-- /panel survey -->

        <!-- ════════════ PANEL TAKSASI ════════════ -->
        <div class="tab-panel space-y-5 hidden" data-panel="taksasi">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Referensi Harga &amp; Penyesuaian</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Sumber Harga</label>
                    <select name="sumber_harga" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['OLX', 'Mobil123', 'Carmudi', 'Dealer', 'Showroom', 'Referensi Internal'] as $s): ?>
                        <option value="<?= $s ?>" <?= $sel($det['sumber_harga'] ?? '', $s) ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="lbl">Harga Referensi (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#hargaReferensi"
                           value="<?= esc($det['harga_referensi'] ?? '') ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="harga_referensi" id="hargaReferensi" value="<?= esc($det['harga_referensi'] ?? 0) ?>" class="calc-taksasi">
                </div>
            </div>
            <div class="overflow-x-auto">
            <table class="min-w-full text-sm border border-gray-200">
                <thead><tr class="bg-gray-100 text-gray-700 text-xs">
                    <th class="px-3 py-2 text-left border border-gray-200">Faktor</th>
                    <th class="px-3 py-2 text-left border border-gray-200">Kondisi (dari tab Survey)</th>
                    <th class="px-3 py-2 text-right border border-gray-200">Penyesuaian</th>
                </tr></thead>
                <tbody>
                    <tr><td class="px-3 py-2 border border-gray-200">Body</td><td class="px-3 py-2 border border-gray-200" id="adjBodyLbl">—</td><td class="px-3 py-2 border border-gray-200 text-right font-mono" id="adjBody">0%</td></tr>
                    <tr><td class="px-3 py-2 border border-gray-200">Mesin</td><td class="px-3 py-2 border border-gray-200" id="adjMesinLbl">—</td><td class="px-3 py-2 border border-gray-200 text-right font-mono" id="adjMesin">0%</td></tr>
                    <tr><td class="px-3 py-2 border border-gray-200">Ban</td><td class="px-3 py-2 border border-gray-200" id="adjBanLbl">—</td><td class="px-3 py-2 border border-gray-200 text-right font-mono" id="adjBan">0%</td></tr>
                    <tr><td class="px-3 py-2 border border-gray-200">Dokumen</td><td class="px-3 py-2 border border-gray-200" id="adjDokumenLbl">—</td><td class="px-3 py-2 border border-gray-200 text-right font-mono" id="adjDokumen">0%</td></tr>
                    <tr class="bg-amber-50 font-semibold"><td class="px-3 py-2 border border-gray-200" colspan="2">Total Penyesuaian</td><td class="px-3 py-2 border border-gray-200 text-right font-mono text-amber-800" id="totalAdj">0%</td></tr>
                </tbody>
            </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-orange-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Kesimpulan — Taksasi &amp; LTV</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="lbl font-semibold text-amber-700">Nilai Pasar Wajar (Rp)</label>
                    <input type="text" id="nilaiPasar" readonly value="<?= number_format((int)($det['nilai_pasar'] ?? 0), 0, ',', '.') ?>" class="ipt bg-amber-50 font-mono text-amber-800 font-semibold">
                    <p class="frm">= Harga Referensi × (1 + Total Penyesuaian)</p>
                </div>
                <div>
                    <label class="lbl">Haircut (%)</label>
                    <input type="number" step="0.01" name="haircut" id="haircut" value="<?= esc($det['haircut'] ?? 0) ?>" min="0" max="100" class="ipt calc-taksasi">
                    <p class="frm">Mobil 20–30%, Motor 25–35% (parameter kebijakan)</p>
                </div>
                <div>
                    <label class="lbl">% Likuidasi</label>
                    <input type="text" id="persenLikuidasi" readonly value="<?= esc($det['persen_likuidasi'] ?? 0) ?>" class="ipt bg-gray-50 font-mono">
                    <p class="frm">= 100% − Haircut</p>
                </div>
                <div>
                    <label class="lbl font-semibold text-gray-700">Nilai Likuidasi (Rp)</label>
                    <input type="text" id="nilaiLikuidasi" readonly value="<?= number_format((int)($det['nilai_likuidasi'] ?? 0), 0, ',', '.') ?>" class="ipt bg-gray-50 font-mono">
                    <p class="frm">= Nilai Pasar × % Likuidasi</p>
                </div>
                <div>
                    <label class="lbl font-bold text-orange-700">Nilai Taksasi (Rp)</label>
                    <input type="text" id="nilaiTaksasi" readonly value="<?= number_format((int)($det['nilai_taksasi'] ?? 0), 0, ',', '.') ?>" class="ipt bg-orange-50 font-mono text-orange-800 font-bold">
                    <p class="frm">= Nilai Pasar Wajar</p>
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-semibold text-green-700">Maksimal Plafond dari Agunan (Rp)</label>
                    <input type="text" id="maksPlafond" readonly value="<?= number_format((int)($det['maks_plafond'] ?? 0), 0, ',', '.') ?>" class="ipt bg-green-50 font-mono text-green-800 font-semibold">
                    <p class="frm">= % Likuidasi × Nilai Taksasi (= Nilai Likuidasi)</p>
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-bold" id="ltvLabel">Rasio LTV (%)</label>
                    <p class="text-xs text-gray-500 mb-1">= Plafond Diajukan (Rp <?= number_format((int) ($pengajuan['plafond_diajukan'] ?? 0), 0, ',', '.') ?>) ÷ Nilai Taksasi × 100% — batas ltv_max <?= rtrim(rtrim(number_format($ltvMax, 2, '.', ''), '0'), '.') ?>%</p>
                    <input type="text" id="rasioLtv" readonly value="<?= esc($det['rasio_ltv'] ?? 0) ?>" class="ipt font-mono font-bold text-base w-40">
                </div>
                <div class="md:col-span-2">
                    <label class="lbl">Status Agunan</label>
                    <div id="statusBadge" class="px-3 py-2 rounded-lg text-base font-bold text-center bg-gray-100 text-gray-500">—</div>
                </div>
            </div>
        </div>
        </div><!-- /panel taksasi -->

        <!-- ════════════ PANEL BERITA ACARA ════════════ -->
        <div class="tab-panel space-y-5 hidden" data-panel="batj">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Pengikatan Fidusia &amp; Asuransi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><label class="lbl">No. Sertifikat Fidusia</label><input type="text" name="no_sertifikat_fidusia" value="<?= esc($det['no_sertifikat_fidusia'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Tgl Fidusia</label><input type="date" name="tgl_fidusia" value="<?= esc($det['tgl_fidusia'] ?? '') ?>" class="ipt"></div>
                <div></div>
                <div><label class="lbl">Polis Asuransi</label><input type="text" name="polis_asuransi" value="<?= esc($det['polis_asuransi'] ?? '') ?>" class="ipt"></div>
                <div>
                    <label class="lbl">Jenis Asuransi</label>
                    <select name="jenis_asuransi" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['All Risk', 'TLO'] as $ja): ?>
                        <option value="<?= $ja ?>" <?= $sel($det['jenis_asuransi'] ?? '', $ja) ?>><?= $ja ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label class="lbl">Tgl Akhir Polis</label><input type="date" name="tgl_akhir_polis" value="<?= esc($det['tgl_akhir_polis'] ?? '') ?>" class="ipt"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-800">Berita Acara Taksasi Jaminan (BATJ)</h3>
                <a href="<?= base_url('analis/agunan/batj/' . hid_encode((int)$agunan['id'])) ?>" target="_blank"
                   class="px-3 py-1.5 text-xs bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100">
                    <i class="fa-solid fa-print mr-1"></i> Cetak BATJ
                </a>
            </div>
            <p class="text-xs text-gray-500">Cetak memakai data tersimpan terakhir — simpan dulu sebelum mencetak.</p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div><label class="lbl">Tanggal Berita Acara</label><input type="date" name="batj[tanggal_ba]" value="<?= esc($ba['tanggal_ba'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Pelaksana / Analis</label><input type="text" name="batj[pelaksana_analis]" value="<?= esc($ba['pelaksana_analis'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Kepala Unit</label><input type="text" name="batj[kepala_unit]" value="<?= esc($ba['kepala_unit'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Pendamping</label><input type="text" name="batj[pendamping]" value="<?= esc($ba['pendamping'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Hubungan Pemilik</label><input type="text" name="batj[hubungan_pemilik]" value="<?= esc($ba['hubungan_pemilik'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Tujuan Fasilitas</label><input type="text" name="batj[tujuan_fasilitas]" value="<?= esc($ba['tujuan_fasilitas'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">No. Surat Permohonan</label><input type="text" name="batj[no_surat_permohonan]" value="<?= esc($ba['no_surat_permohonan'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Tanggal Surat</label><input type="date" name="batj[tgl_surat]" value="<?= esc($ba['tgl_surat'] ?? '') ?>" class="ipt"></div>
                <div></div>
                <div class="md:col-span-3"><label class="lbl">Asumsi &amp; Syarat Pembatasan</label><textarea name="batj[asumsi_syarat]" rows="3" class="ipt"><?= esc($ba['asumsi_syarat'] ?? '') ?></textarea></div>
                <div class="md:col-span-3"><label class="lbl font-semibold text-gray-700">Kesimpulan &amp; Rekomendasi</label><textarea name="batj[kesimpulan_rekomendasi]" rows="3" class="ipt"><?= esc($ba['kesimpulan_rekomendasi'] ?? '') ?></textarea></div>
            </div>
        </div>
        </div><!-- /panel batj -->

        </fieldset>
        <?php if (! $readonly): ?>
        <div class="flex justify-end gap-2 mt-5">
            <a href="<?= base_url('analis/agunan/' . hid_encode((int)$agunan['pengajuan_id'])) ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan Detail Agunan
            </button>
        </div>
        <?php endif; ?>
    </form>

    <!-- ════════════ PANEL DOKUMEN (form terpisah) ════════════ -->
    <div class="tab-panel space-y-5 hidden" data-panel="dokumen">
        <?php if (! $readonly): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Upload Dokumen / Foto Kendaraan</h3>
            <p class="text-xs text-gray-500">Format: JPG, PNG, atau PDF — maks 5 MB per file.</p>
            <form action="<?= base_url('analis/agunan/kendaraan/upload/' . hid_encode((int)$agunan['id'])) ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <?= csrf_field() ?>
                <div>
                    <label class="lbl">Jenis Dokumen</label>
                    <select name="jenis" required class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach ($jenisDokumen as $key => $lbl): ?>
                        <option value="<?= $key ?>"><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label class="lbl">File</label><input type="file" name="file" required accept=".jpg,.jpeg,.png,.pdf" class="ipt"></div>
                <div>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg w-full">
                        <i class="fa-solid fa-upload mr-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-3">
            <h3 class="text-base font-semibold text-gray-800">Dokumen Tersimpan</h3>
            <?php if (empty($dokumens)): ?>
            <p class="text-sm text-gray-400 italic py-4 text-center">Belum ada dokumen diupload.</p>
            <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($dokumens as $dok): ?>
                <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <i class="fa-solid <?= str_contains((string)($dok['mime_type'] ?? ''), 'pdf') ? 'fa-file-pdf text-red-500' : 'fa-image text-blue-500' ?> text-lg"></i>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate"><?= esc($jenisDokumen[$dok['jenis']] ?? ucfirst((string)$dok['jenis'])) ?></p>
                        <p class="text-xs text-gray-500 truncate"><?= esc($dok['file_name']) ?> — <?= number_format(((int)$dok['file_size']) / 1024, 0) ?> KB</p>
                    </div>
                    <a href="<?= base_url('analis/agunan/kendaraan/dokumen/' . hid_encode((int)$dok['id'])) ?>" class="px-3 py-1.5 text-xs bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100"><i class="fa-solid fa-download"></i></a>
                    <?php if (! $readonly): ?>
                    <a href="<?= base_url('analis/agunan/kendaraan/dokumen-delete/' . hid_encode((int)$dok['id'])) ?>"
                       onclick="return confirm('Hapus dokumen ini?')"
                       class="px-3 py-1.5 text-xs bg-red-50 text-red-600 rounded-lg hover:bg-red-100"><i class="fa-solid fa-trash"></i></a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div><!-- /panel dokumen -->

</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
.lbl { display: block; font-size: .7rem; font-weight: 600; color: #4b5563; margin-bottom: .2rem; text-transform: uppercase; letter-spacing: .04em; }
.ipt { width: 100%; padding: .45rem .6rem; border: 1px solid #e5e7eb; border-radius: .5rem; font-size: .85rem; }
.tab-btn { padding: .55rem 1rem; font-size: .85rem; font-weight: 600; color: #6b7280; border-bottom: 2px solid transparent; margin-bottom: -1px; }
.tab-btn.tab-active { color: #ea580c; border-bottom-color: #ea580c; }
.frm { display: block; font-size: 10px; font-weight: 400; color: #9ca3af; text-transform: none; letter-spacing: normal; margin-top: 2px; line-height: 1.3; }
</style>
<script>
(function() {
    var plafondDiajukan = <?= (int) ($pengajuan['plafond_diajukan'] ?? 0) ?>;
    var usiaMaxMobil    = <?= $usiaMaxMobil ?>;
    var usiaMaxMotor    = <?= $usiaMaxMotor ?>;
    var ltvMax          = <?= $ltvMax ?>;

    // Peta penyesuaian (§8) — mirror DetailAgunanKendaraanModel::ADJ_MAP. null = knockout (BPKB Bermasalah).
    var ADJ_MAP = {
        body:    {'Sangat Baik': 0.03, 'Baik': 0, 'Cukup': -0.05, 'Kurang': -0.10, 'Rusak Berat': -0.20},
        mesin:   {'Sangat Baik': 0.02, 'Baik': 0, 'Cukup': -0.05, 'Kurang': -0.10, 'Rusak Berat': -0.20},
        ban:     {'Baru': 0.01, 'Baik': 0, 'Cukup': -0.02, 'Tipis': -0.05, 'Harus Diganti': -0.10},
        dokumen: {'Lengkap': 0, 'Pajak Mati < 1 Tahun': -0.02, 'Pajak Mati > 1 Tahun': -0.05, 'STNK Bermasalah': -0.10, 'BPKB Bermasalah': null}
    };

    function el(id) { return document.getElementById(id); }
    function nv(name) { var e = document.querySelector('[name="' + name + '"]'); return e ? (parseFloat(e.value) || 0) : 0; }
    function sv(name) { var e = document.querySelector('[name="' + name + '"]'); return e ? (e.value || '') : ''; }
    function fmt(n) { return Math.round(n).toLocaleString('id-ID'); }
    function pctTxt(f) { return (Math.round(f * 10000) / 100) + '%'; }

    // ── Tab switcher ──
    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var name = this.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.toggle('tab-active', b === btn); });
            document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.toggle('hidden', p.dataset.panel !== name); });
        });
    });
    function activateTab(name) {
        var btn = document.querySelector('.tab-btn[data-tab="' + name + '"]');
        if (btn) btn.click();
    }

    var dokKnockout = false;

    // ── Eligibility usia (§3a) ──
    function recalcElig() {
        var jenis = sv('jenis');
        var pem   = nv('tahun_pembuatan');
        var jt    = nv('tahun_jatuh_tempo');
        var usia  = (pem > 0 && jt > 0) ? (jt - pem) : 0;
        var batas = (jenis.toLowerCase() === 'motor') ? usiaMaxMotor : usiaMaxMobil;
        var eligible = (pem > 0 && jt > 0 && usia >= 0 && usia <= batas);
        if (el('usiaJatuhTempo')) el('usiaJatuhTempo').value = usia;
        var badge = el('eligBadge');
        if (badge) {
            if (pem <= 0 || jt <= 0) { badge.textContent = '—'; badge.className = 'px-3 py-2 rounded-lg text-sm font-semibold text-center bg-gray-100 text-gray-500'; }
            else if (eligible)       { badge.textContent = 'LOLOS (' + usia + ' th ≤ ' + batas + ' th)'; badge.className = 'px-3 py-2 rounded-lg text-sm font-semibold text-center bg-green-100 text-green-700'; }
            else                     { badge.textContent = 'TIDAK LAYAK (usia ' + usia + ' th)'; badge.className = 'px-3 py-2 rounded-lg text-sm font-semibold text-center bg-red-100 text-red-700'; }
        }
        return eligible;
    }

    // ── Status legal (knockout) ──
    function recalcLegal() {
        var leasing = sv('status_leasing'), blokir = sv('status_blokir');
        var rangka  = sv('cek_fisik_rangka'), mesin = sv('cek_fisik_mesin');
        var bpkb    = sv('keaslian_bpkb'), nama = sv('nama_sesuai_debitur');
        var knock =
            (leasing !== '' && leasing.toLowerCase().indexOf('bebas') === -1) ||
            (blokir !== '' && blokir.toLowerCase().indexOf('tidak') === -1) ||
            (rangka !== '' && rangka.toLowerCase().indexOf('sesuai') !== 0) ||
            (mesin !== '' && mesin.toLowerCase().indexOf('sesuai') !== 0) ||
            (bpkb !== '' && bpkb.toLowerCase().indexOf('asli') === -1) ||
            (nama.toLowerCase().indexOf('tidak lengkap') !== -1);
        var bebas = ! knock;
        var badge = el('legalBadge');
        if (badge) {
            badge.textContent = bebas ? 'BEBAS LEASING / BLOKIR' : 'TIDAK LAYAK';
            badge.className = 'px-3 py-2 rounded-lg text-sm font-semibold text-center ' + (bebas ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
        }
        return bebas;
    }

    // ── Penyesuaian + taksasi (§8, §9) ──
    function recalcTaksasi() {
        dokKnockout = false;
        var groups = ['body', 'mesin', 'ban', 'dokumen'];
        var total = 0;
        groups.forEach(function(g) {
            var kondisi = sv('kondisi_' + g);
            var val = (ADJ_MAP[g].hasOwnProperty(kondisi)) ? ADJ_MAP[g][kondisi] : 0;
            if (val === null) { dokKnockout = true; val = 0; }
            total += val;
            var capG = g.charAt(0).toUpperCase() + g.slice(1);
            if (el('adj' + capG))    el('adj' + capG).textContent = pctTxt(val);
            if (el('adj' + capG + 'Lbl')) el('adj' + capG + 'Lbl').textContent = kondisi || '—';
        });
        if (el('totalAdj')) el('totalAdj').textContent = pctTxt(total);

        var harga   = nv('harga_referensi');
        var haircut = nv('haircut');
        var persenLik = Math.max(0, Math.min(100, 100 - haircut));
        var nilaiPasar = Math.round(harga * (1 + total));
        var nilaiLik   = Math.round(nilaiPasar * persenLik / 100);
        var nilaiTaks  = nilaiPasar;
        var maksPlaf   = nilaiLik;
        var ltv = nilaiTaks > 0 ? (plafondDiajukan / nilaiTaks) * 100 : 0;

        if (el('persenLikuidasi')) el('persenLikuidasi').value = persenLik.toFixed(2);
        if (el('nilaiPasar'))      el('nilaiPasar').value = fmt(nilaiPasar);
        if (el('nilaiLikuidasi'))  el('nilaiLikuidasi').value = fmt(nilaiLik);
        if (el('nilaiTaksasi'))    el('nilaiTaksasi').value = fmt(nilaiTaks);
        if (el('maksPlafond'))     el('maksPlafond').value = fmt(maksPlaf);
        var ltvEl = el('rasioLtv');
        if (ltvEl) {
            ltvEl.value = ltv.toFixed(2);
            ltvEl.style.background = ltv > ltvMax ? '#fef2f2' : '#f0fdf4';
            ltvEl.style.color      = ltv > ltvMax ? '#dc2626' : '#15803d';
        }
        return { total: total, nilaiTaks: nilaiTaks, maksPlaf: maksPlaf, ltv: ltv };
    }

    // ── Status agunan akhir (§11) ──
    function recalcStatus() {
        var eligible = recalcElig();
        var legal    = recalcLegal();
        var t        = recalcTaksasi();
        var layak = eligible && legal && ! dokKnockout && t.total >= -0.40 && t.nilaiTaks > 0
            && (plafondDiajukan <= 0 || plafondDiajukan <= t.maksPlaf)
            && (plafondDiajukan <= 0 || t.ltv <= ltvMax);
        var badge = el('statusBadge');
        if (badge) {
            badge.textContent = layak ? 'LAYAK' : 'TIDAK LAYAK';
            badge.className = 'px-3 py-2 rounded-lg text-base font-bold text-center ' + (layak ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
        }
    }

    document.querySelectorAll('.calc-elig').forEach(function(e) { e.addEventListener('input', recalcStatus); e.addEventListener('change', recalcStatus); });
    document.querySelectorAll('.calc-legal').forEach(function(e) { e.addEventListener('change', recalcStatus); });
    document.querySelectorAll('.calc-taksasi').forEach(function(e) { e.addEventListener('input', recalcStatus); e.addEventListener('change', recalcStatus); });

    if (window.location.hash === '#dokumen') activateTab('dokumen');
    recalcStatus();
})();
</script>
<?= $this->endSection() ?>
