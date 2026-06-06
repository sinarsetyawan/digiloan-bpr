<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $readonly = in_array(session('role'), ['sales', 'pimpinan'], true)
    || ! in_array($pengajuan['status'], ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND'], true); // hanya lihat: sales/pimpinan, atau analis pada pengajuan yang sudah selesai ?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto space-y-5">

    <a href="<?= base_url('analis/agunan/' . hid_encode((int)$agunan['pengajuan_id'])) ?>" class="text-sm text-gray-500 hover:text-primary-600">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar Agunan
    </a>

    <?php if ($readonly): ?>
    <div class="text-xs text-amber-700 bg-amber-50 border border-amber-200 px-3 py-2 rounded-lg">
        <i class="fa-solid fa-lock mr-1"></i> Mode lihat saja — data agunan tidak dapat diubah.
    </div>
    <?php endif; ?>

    <form action="<?= base_url('analis/agunan/detail/store/' . hid_encode((int)$agunan['id'])) ?>" method="post" id="formAgunan">
        <?= csrf_field() ?>
        <fieldset style="display:contents"<?= $readonly ? ' disabled' : '' ?>>

        <!-- Identitas Jaminan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Identitas Jaminan — <?= esc($agunan['jenis_agunan']) ?></h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="lbl">Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_pemeriksaan" value="<?= esc($detail['tanggal_pemeriksaan'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Nama Pemegang Hak</label>
                    <input type="text" name="nama_pemegang_hak" value="<?= esc($detail['nama_pemegang_hak'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">No. Telepon Pemegang Hak</label>
                    <input type="text" name="no_telp_pemegang_hak" value="<?= esc($detail['no_telp_pemegang_hak'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Nomor Sertifikat</label>
                    <input type="text" name="no_sertifikat" value="<?= esc($detail['no_sertifikat'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Tanggal Sertifikat</label>
                    <input type="date" name="tanggal_sertifikat" value="<?= esc($detail['tanggal_sertifikat'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Jenis Dokumen</label>
                    <select name="jenis_dokumen" id="jenisDokumen" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <option value="SHM" <?= (($detail['jenis_dokumen'] ?? '') === 'SHM') ? 'selected' : '' ?>>SHM</option>
                        <option value="SHGB" <?= (($detail['jenis_dokumen'] ?? '') === 'SHGB') ? 'selected' : '' ?>>SHGB</option>
                    </select>
                </div>
                <div id="berlakuSdBox" class="<?= (($detail['jenis_dokumen'] ?? '') !== 'SHGB') ? 'hidden' : '' ?>">
                    <label class="lbl">Berlaku s/d (SHGB)</label>
                    <input type="date" name="berlaku_sd" value="<?= esc($detail['berlaku_sd'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Hubungan Pemegang Hak</label>
                    <select name="hubungan_pemegang_hak" class="ipt bg-white">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Sendiri','Keluarga','Pihak Ketiga'] as $h): ?>
                        <option value="<?= $h ?>" <?= (($detail['hubungan_pemegang_hak'] ?? '') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="lbl">Nama Jalan / Perumahan</label>
                    <input type="text" name="nama_jalan" value="<?= esc($detail['nama_jalan'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Kelurahan</label>
                    <input type="text" name="kelurahan" value="<?= esc($detail['kelurahan'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Kecamatan</label>
                    <input type="text" name="kecamatan" value="<?= esc($detail['kecamatan'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Kabupaten / Kota</label>
                    <input type="text" name="kabupaten" value="<?= esc($detail['kabupaten'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Provinsi</label>
                    <input type="text" name="provinsi" value="<?= esc($detail['provinsi'] ?? '') ?>" class="ipt">
                </div>
            </div>
        </div>

        <!-- Objek Jaminan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Objek Jaminan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="lbl">Batas Utara</label><input type="text" name="batas_utara" value="<?= esc($detail['batas_utara'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Batas Timur</label><input type="text" name="batas_timur" value="<?= esc($detail['batas_timur'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Batas Selatan</label><input type="text" name="batas_selatan" value="<?= esc($detail['batas_selatan'] ?? '') ?>" class="ipt"></div>
                <div><label class="lbl">Batas Barat</label><input type="text" name="batas_barat" value="<?= esc($detail['batas_barat'] ?? '') ?>" class="ipt"></div>
                <div>
                    <label class="lbl">Lebar Akses Jalan Masuk (Jalan Menuju Objek Jaminan)</label>
                    <input type="number" step="0.01" name="lebar_jalan_masuk" value="<?= esc($detail['lebar_jalan_masuk'] ?? 0) ?>" min="0" class="ipt">
                </div>
                <div>
                    <label class="lbl">Lebar Akses Jalan Lingkungan (Jalan depan objek jaminan)</label>
                    <input type="number" step="0.01" name="lebar_jalan_lingkungan" value="<?= esc($detail['lebar_jalan_lingkungan'] ?? 0) ?>" min="0" class="ipt">
                </div>
            </div>
        </div>

        <!-- Taksasi & LTV -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Perhitungan Taksasi & LTV</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Luas Tanah (m²)</label>
                    <input type="number" step="0.01" name="luas_tanah" id="luasTanah" value="<?= esc($detail['luas_tanah'] ?? 0) ?>" min="0" class="ipt calc-taksasi">
                </div>
                <div>
                    <label class="lbl">Nilai Indikasi Tanah per m² (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#nilaiTanah"
                           value="<?= esc($detail['nilai_indikasi_tanah'] ?? '') ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="nilai_indikasi_tanah" id="nilaiTanah"
                           value="<?= esc($detail['nilai_indikasi_tanah'] ?? 0) ?>" class="calc-taksasi">
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-semibold text-amber-700">Taksasi Tanah (Rp)</label>
                    <input type="number" id="taksasiTanah" readonly value="<?= esc($detail['taksasi_tanah'] ?? 0) ?>" class="ipt bg-amber-50 font-mono text-amber-800 font-semibold">
                </div>

                <?php if ($agunan['jenis_agunan'] === 'Tanah & Bangunan'): ?>
                <div>
                    <label class="lbl">Luas Bangunan (m²)</label>
                    <input type="number" step="0.01" name="luas_bangunan" id="luasBangunan" value="<?= esc($detail['luas_bangunan'] ?? 0) ?>" min="0" class="ipt calc-taksasi">
                </div>
                <div>
                    <label class="lbl">Nilai Indikasi Bangunan per m² (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#nilaiBangunan"
                           value="<?= esc($detail['nilai_indikasi_bangunan'] ?? '') ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="nilai_indikasi_bangunan" id="nilaiBangunan"
                           value="<?= esc($detail['nilai_indikasi_bangunan'] ?? 0) ?>" class="calc-taksasi">
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-semibold text-amber-700">Taksasi Bangunan (Rp)</label>
                    <input type="number" id="taksasiBangunan" readonly value="<?= esc($detail['taksasi_bangunan'] ?? 0) ?>" class="ipt bg-amber-50 font-mono text-amber-800 font-semibold">
                </div>
                <?php else: ?>
                <input type="hidden" name="luas_bangunan" value="0">
                <input type="hidden" name="nilai_indikasi_bangunan" value="0">
                <?php endif; ?>

                <div class="md:col-span-2">
                    <label class="lbl font-bold text-orange-700">Total Nilai Taksasi (Rp)</label>
                    <input type="number" id="totalTaksasi" readonly value="<?= esc($detail['total_nilai_taksasi'] ?? 0) ?>" class="ipt bg-orange-50 font-mono text-orange-800 text-base font-bold">
                </div>
                <div>
                    <label class="lbl">% Nilai Likuidasi</label>
                    <input type="number" step="0.01" name="persen_likuidasi" id="persenLikuidasi" value="<?= esc($detail['persen_likuidasi'] ?? 0) ?>" min="0" max="100" class="ipt calc-taksasi">
                </div>
                <div>
                    <label class="lbl font-semibold text-green-700">Maksimal Plafond dari Agunan (Rp)</label>
                    <input type="number" id="maksPlafond" readonly value="<?= esc($detail['maks_plafond'] ?? 0) ?>" class="ipt bg-green-50 font-mono text-green-800 font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-bold" id="ltvLabel">Rasio LTV (%)</label>
                    <p class="text-xs text-gray-500 mb-1">= Plafond Diajukan (Rp <?= number_format((int) ($pengajuan['plafond_diajukan'] ?? 0), 0, ',', '.') ?>) ÷ Total Taksasi × 100%</p>
                    <input type="number" step="0.01" id="rasioLtv" readonly value="<?= esc($detail['rasio_ltv'] ?? 0) ?>" class="ipt font-mono font-bold text-base w-40">
                </div>
            </div>
        </div>

        <!-- Sertifikat (max 2) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Data Sertifikat (maks 2)</h3>
            <?php for ($i = 0; $i < 2; $i++):
                $s = $sertifikats[$i] ?? []; ?>
            <div class="border border-gray-200 rounded-lg p-4">
                <p class="text-xs font-bold text-gray-600 mb-3 uppercase">Sertifikat <?= $i + 1 ?></p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <div>
                        <label class="lbl">Jenis Sertifikat</label>
                        <select name="sertifikat[<?= $i ?>][jenis_sertifikat]" class="ipt bg-white text-xs">
                            <option value="">—</option>
                            <option value="SHM" <?= (($s['jenis_sertifikat'] ?? '') === 'SHM') ? 'selected' : '' ?>>SHM</option>
                            <option value="SHGB" <?= (($s['jenis_sertifikat'] ?? '') === 'SHGB') ? 'selected' : '' ?>>SHGB</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">No. Sertifikat</label>
                        <input type="text" name="sertifikat[<?= $i ?>][no_sertifikat]" value="<?= esc($s['no_sertifikat'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Nama Pemegang Hak</label>
                        <input type="text" name="sertifikat[<?= $i ?>][nama_pemegang_hak]" value="<?= esc($s['nama_pemegang_hak'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Tgl Sertifikat</label>
                        <input type="date" name="sertifikat[<?= $i ?>][tanggal_sertifikat]" value="<?= esc($s['tanggal_sertifikat'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Tgl Berakhir</label>
                        <input type="date" name="sertifikat[<?= $i ?>][tgl_berakhir]" value="<?= esc($s['tgl_berakhir'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Luas Tanah (m²)</label>
                        <input type="number" step="0.01" name="sertifikat[<?= $i ?>][luas_tanah]" value="<?= esc($s['luas_tanah'] ?? 0) ?>" class="ipt text-xs">
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <!-- PBG -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">PBG (Persetujuan Bangunan Gedung)</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="lbl">No. PBG</label>
                    <input type="text" name="pbg[no_pbg]" value="<?= esc($pbg['no_pbg'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Nama di PBG</label>
                    <input type="text" name="pbg[nama_di_pbg]" value="<?= esc($pbg['nama_di_pbg'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Tanggal PBG</label>
                    <input type="date" name="pbg[tanggal_pbg]" value="<?= esc($pbg['tanggal_pbg'] ?? '') ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Luas Bangunan PBG/PBB (m²)</label>
                    <input type="number" step="0.01" name="pbg[luas_bangunan_pbg]" value="<?= esc($pbg['luas_bangunan_pbg'] ?? 0) ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Luas Bangunan Aktual OTS (m²)</label>
                    <input type="number" step="0.01" name="pbg[luas_bangunan_aktual]" value="<?= esc($pbg['luas_bangunan_aktual'] ?? 0) ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Luas Tanah PBG/PBB (m²)</label>
                    <input type="number" step="0.01" name="pbg[luas_tanah_pbg]" value="<?= esc($pbg['luas_tanah_pbg'] ?? 0) ?>" class="ipt">
                </div>
                <div>
                    <label class="lbl">Luas Tanah Sertifikat (m²)</label>
                    <input type="number" step="0.01" name="pbg[luas_tanah_sertifikat]" value="<?= esc($pbg['luas_tanah_sertifikat'] ?? 0) ?>" class="ipt">
                </div>
            </div>
        </div>

        <!-- Data Pembanding (max 2) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Data Pembanding (maks 2)</h3>
            <?php for ($i = 0; $i < 2; $i++):
                $p = $pembandings[$i] ?? []; ?>
            <div class="border border-gray-200 rounded-lg p-4">
                <p class="text-xs font-bold text-gray-600 mb-3 uppercase">Pembanding <?= $i + 1 ?></p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <label class="lbl">Alamat Pembanding</label>
                        <input type="text" name="pembanding[<?= $i ?>][alamat]" value="<?= esc($p['alamat'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Jarak dengan Objek (m)</label>
                        <input type="number" step="0.01" name="pembanding[<?= $i ?>][jarak]" value="<?= esc($p['jarak'] ?? 0) ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Nama yang Dihubungi</label>
                        <input type="text" name="pembanding[<?= $i ?>][nama_yang_dihubungi]" value="<?= esc($p['nama_yang_dihubungi'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">No. Telepon</label>
                        <input type="text" name="pembanding[<?= $i ?>][no_telepon]" value="<?= esc($p['no_telepon'] ?? '') ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Luas Tanah (m²)</label>
                        <input type="number" step="0.01" name="pembanding[<?= $i ?>][luas_tanah]" value="<?= esc($p['luas_tanah'] ?? 0) ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Luas Bangunan (m²)</label>
                        <input type="number" step="0.01" name="pembanding[<?= $i ?>][luas_bangunan]" value="<?= esc($p['luas_bangunan'] ?? 0) ?>" class="ipt text-xs">
                    </div>
                    <div>
                        <label class="lbl">Jenis Sertifikat</label>
                        <select name="pembanding[<?= $i ?>][jenis_sertifikat]" class="ipt bg-white text-xs">
                            <option value="">—</option>
                            <option value="SHM" <?= (($p['jenis_sertifikat'] ?? '') === 'SHM') ? 'selected' : '' ?>>SHM</option>
                            <option value="SHGB" <?= (($p['jenis_sertifikat'] ?? '') === 'SHGB') ? 'selected' : '' ?>>SHGB</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Harga Penawaran (Rp)</label>
                        <input type="text" inputmode="numeric" data-ribuan data-target="#_harga_penawaran_<?= $i ?>"
                               value="<?= esc($p['harga_penawaran'] ?? '') ?>" placeholder="0" class="ipt text-xs">
                        <input type="hidden" name="pembanding[<?= $i ?>][harga_penawaran]" id="_harga_penawaran_<?= $i ?>"
                               value="<?= esc($p['harga_penawaran'] ?? 0) ?>">
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        </fieldset>
        <?php if (! $readonly): ?>
        <div class="flex justify-end gap-2">
            <a href="<?= base_url('analis/agunan/' . hid_encode((int)$agunan['pengajuan_id'])) ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan Detail Agunan
            </button>
        </div>
        <?php endif; ?>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
.lbl { display: block; font-size: .7rem; font-weight: 600; color: #4b5563; margin-bottom: .2rem; text-transform: uppercase; letter-spacing: .04em; }
.req { color: #ef4444; }
.ipt { width: 100%; padding: .45rem .6rem; border: 1px solid #e5e7eb; border-radius: .5rem; font-size: .85rem; }
</style>
<script>
(function() {
    var plafondDiajukan = <?= (int) ($pengajuan['plafond_diajukan'] ?? 0) ?>;

    function v(id) { var el = document.getElementById(id); return el ? (parseFloat(el.value) || 0) : 0; }
    function vn(name) { var el = document.querySelector('[name="' + name + '"]'); return el ? (parseFloat(el.value) || 0) : 0; }

    function recalcTaksasi() {
        var luasTanah  = vn('luas_tanah');
        var nilaiTanah = vn('nilai_indikasi_tanah');
        var taksasiTanah = Math.round(luasTanah * nilaiTanah);

        var luasBangunan  = vn('luas_bangunan');
        var nilaiBangunan = vn('nilai_indikasi_bangunan');
        var taksasiBangunan = Math.round(luasBangunan * nilaiBangunan);

        var totalTaksasi = taksasiTanah + taksasiBangunan;
        var persen = v('persenLikuidasi');
        var maksPlafond = Math.round(totalTaksasi * persen / 100);
        var ltv = totalTaksasi > 0 ? ((plafondDiajukan / totalTaksasi) * 100) : 0;

        var set = function(id, val) { var el = document.getElementById(id); if (el) el.value = Math.round(val); };
        set('taksasiTanah',   taksasiTanah);
        set('taksasiBangunan', taksasiBangunan);
        set('totalTaksasi',   totalTaksasi);
        set('maksPlafond',    maksPlafond);

        var ltvEl = document.getElementById('rasioLtv');
        if (ltvEl) ltvEl.value = ltv.toFixed(2);

        var ltvLbl = document.getElementById('ltvLabel');
        if (ltvLbl) ltvLbl.style.color = ltv > 80 ? '#dc2626' : '#374151';
        if (ltvEl) {
            ltvEl.style.background = ltv > 80 ? '#fef2f2' : '#f0fdf4';
            ltvEl.style.color      = ltv > 80 ? '#dc2626' : '#15803d';
        }
    }

    document.querySelectorAll('.calc-taksasi').forEach(function(el) {
        el.addEventListener('input', recalcTaksasi);
    });

    document.getElementById('jenisDokumen')?.addEventListener('change', function() {
        var box = document.getElementById('berlakuSdBox');
        if (box) box.classList.toggle('hidden', this.value !== 'SHGB');
    });

    recalcTaksasi();
})();
</script>
<?= $this->endSection() ?>
