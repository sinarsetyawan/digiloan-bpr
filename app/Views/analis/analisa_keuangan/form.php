<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
    $role     = session('role');
    $readonly = in_array($role, ['sales', 'pimpinan'], true)
        || ! in_array($pengajuan['status'], ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND'], true); // hanya lihat: sales/pimpinan, atau analis pada pengajuan yang sudah selesai
    $backUrl  = match ($role) {
        'sales'    => base_url('sales/prospek/view/' . hid_encode((int)$pengajuan['id'])),
        'pimpinan' => base_url('pimpinan/antrian/view/' . hid_encode((int)$pengajuan['id'])),
        default    => base_url('analis/antrian/view/' . hid_encode((int)$pengajuan['id'])),
    };
?>
<div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="<?= $backUrl ?>" class="text-sm text-gray-500 hover:text-primary-600">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Detail Pengajuan
        </a>
    </div>

    <?php if ($readonly): ?>
    <div class="text-xs text-amber-700 bg-amber-50 border border-amber-200 px-3 py-2 rounded-lg">
        <i class="fa-solid fa-lock mr-1"></i> Mode lihat saja — data analisa tidak dapat diubah.
    </div>
    <?php endif; ?>

    <form action="<?= base_url('analis/keuangan/store/' . hid_encode((int)$pengajuan['id'])) ?>" method="post" id="formKeuangan">
        <?= csrf_field() ?>
        <fieldset style="display:contents"<?= $readonly ? ' disabled' : '' ?>>

        <!-- ── Laporan Laba Rugi ── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Laporan Laba Rugi Usaha <span class="text-xs text-gray-500 font-normal">(per bulan)</span></h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="lbl">Pendapatan Usaha (Rp) <span class="req">*</span></label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_pendapatan_usaha" value="<?= esc(old('pendapatan_usaha', $existing['pendapatan_usaha'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="pendapatan_usaha" id="_pendapatan_usaha" value="<?= esc(old('pendapatan_usaha', $existing['pendapatan_usaha'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Pendapatan Lainnya (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_pendapatan_lainnya" value="<?= esc(old('pendapatan_lainnya', $existing['pendapatan_lainnya'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="pendapatan_lainnya" id="_pendapatan_lainnya" value="<?= esc(old('pendapatan_lainnya', $existing['pendapatan_lainnya'] ?? 0)) ?>" class="calc-field">
                </div>
                <div class="md:col-span-2">
                    <label class="lbl font-semibold text-blue-700">Total Pendapatan (Rp)</label>
                    <input type="text" id="total_pendapatan" readonly value="<?= number_format((int)($existing['total_pendapatan'] ?? 0), 0, ',', '.') ?>" class="ipt bg-blue-50 font-mono text-blue-800 font-semibold">
                </div>

                <div>
                    <label class="lbl">Harga Pokok Pembelian (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_hpp_pembelian" value="<?= esc(old('hpp_pembelian', $existing['hpp_pembelian'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="hpp_pembelian" id="_hpp_pembelian" value="<?= esc(old('hpp_pembelian', $existing['hpp_pembelian'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Biaya Operasional Produk (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_biaya_ops_produk" value="<?= esc(old('biaya_ops_produk', $existing['biaya_ops_produk'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="biaya_ops_produk" id="_biaya_ops_produk" value="<?= esc(old('biaya_ops_produk', $existing['biaya_ops_produk'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl font-semibold text-gray-700">Harga Pokok Penjualan (Rp)</label>
                    <input type="text" id="hpp" readonly value="<?= number_format((int)($existing['hpp'] ?? 0), 0, ',', '.') ?>" class="ipt bg-gray-50 font-mono">
                </div>
                <div>
                    <label class="lbl font-semibold text-emerald-700">Laba Kotor (Rp)</label>
                    <input type="text" id="laba_kotor" readonly value="<?= number_format((int)($existing['laba_kotor'] ?? 0), 0, ',', '.') ?>" class="ipt bg-emerald-50 font-mono text-emerald-800 font-semibold">
                </div>
            </div>
        </div>

        <!-- ── Biaya Operasional & Pemasaran ── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Biaya Operasional & Pemasaran</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="lbl">Sewa / Kontrak (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_sewa_kontrak" value="<?= esc(old('sewa_kontrak', $existing['sewa_kontrak'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="sewa_kontrak" id="_sewa_kontrak" value="<?= esc(old('sewa_kontrak', $existing['sewa_kontrak'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Gaji Pegawai (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_gaji_pegawai" value="<?= esc(old('gaji_pegawai', $existing['gaji_pegawai'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="gaji_pegawai" id="_gaji_pegawai" value="<?= esc(old('gaji_pegawai', $existing['gaji_pegawai'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Telepon, Listrik, Air (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_telepon_listrik" value="<?= esc(old('telepon_listrik', $existing['telepon_listrik'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="telepon_listrik" id="_telepon_listrik" value="<?= esc(old('telepon_listrik', $existing['telepon_listrik'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Transportasi (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_transportasi" value="<?= esc(old('transportasi', $existing['transportasi'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="transportasi" id="_transportasi" value="<?= esc(old('transportasi', $existing['transportasi'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Pengeluaran Lainnya (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_pengeluaran_lainnya" value="<?= esc(old('pengeluaran_lainnya', $existing['pengeluaran_lainnya'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="pengeluaran_lainnya" id="_pengeluaran_lainnya" value="<?= esc(old('pengeluaran_lainnya', $existing['pengeluaran_lainnya'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl font-semibold text-gray-700">Total Biaya Ops (Rp)</label>
                    <input type="text" id="total_biaya_ops" readonly value="<?= number_format((int)($existing['total_biaya_ops'] ?? 0), 0, ',', '.') ?>" class="ipt bg-gray-50 font-mono">
                </div>
                <div>
                    <label class="lbl">Biaya Promosi & Iklan (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_biaya_promosi" value="<?= esc(old('biaya_promosi', $existing['biaya_promosi'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="biaya_promosi" id="_biaya_promosi" value="<?= esc(old('biaya_promosi', $existing['biaya_promosi'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Souvenir / Komisi (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_komisi_penjualan" value="<?= esc(old('komisi_penjualan', $existing['komisi_penjualan'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="komisi_penjualan" id="_komisi_penjualan" value="<?= esc(old('komisi_penjualan', $existing['komisi_penjualan'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl font-semibold text-gray-700">Total Beban Pemasaran (Rp)</label>
                    <input type="text" id="total_beban_pemasaran" readonly value="<?= number_format((int)($existing['total_beban_pemasaran'] ?? 0), 0, ',', '.') ?>" class="ipt bg-gray-50 font-mono">
                </div>
                <div class="md:col-span-3">
                    <label class="lbl font-bold text-emerald-700">Laba Bersih (Rp)</label>
                    <input type="text" id="laba_bersih" readonly value="<?= number_format((int)($existing['laba_bersih'] ?? 0), 0, ',', '.') ?>" class="ipt bg-emerald-50 font-mono text-emerald-800 text-base font-bold">
                </div>
            </div>
        </div>

        <!-- ── Analisa Rasio Keuangan ── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-semibold text-gray-800">Analisa Rasio Keuangan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="lbl">Biaya Rumah Tangga / Prive (Rp) <span class="req">*</span></label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_biaya_rumah_tangga" value="<?= esc(old('biaya_rumah_tangga', $existing['biaya_rumah_tangga'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="biaya_rumah_tangga" id="_biaya_rumah_tangga" value="<?= esc(old('biaya_rumah_tangga', $existing['biaya_rumah_tangga'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Angsuran Kredit Berjalan (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_angsuran_berjalan" value="<?= esc(old('angsuran_berjalan', $existing['angsuran_berjalan'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="angsuran_berjalan" id="_angsuran_berjalan" value="<?= esc(old('angsuran_berjalan', $existing['angsuran_berjalan'] ?? 0)) ?>" class="calc-field">
                </div>
                <div>
                    <label class="lbl">Rekomendasi Angsuran Baru (Rp)</label>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#_angsuran_baru" value="<?= esc(old('angsuran_baru', $existing['angsuran_baru'] ?? '')) ?>" placeholder="0" class="ipt">
                    <input type="hidden" name="angsuran_baru" id="_angsuran_baru" value="<?= esc(old('angsuran_baru', $existing['angsuran_baru'] ?? 0)) ?>" class="calc-field">
                </div>

                <div>
                    <label class="lbl font-semibold text-blue-700">Disposable Income (Rp)</label>
                    <input type="text" id="disposable_income" readonly value="<?= number_format((int)($existing['disposable_income'] ?? 0), 0, ',', '.') ?>" class="ipt bg-blue-50 font-mono text-blue-800 font-semibold">
                    <p class="text-xs text-gray-500 mt-1">= Laba Bersih − Biaya Rumah Tangga</p>
                </div>
                <div>
                    <label class="lbl font-semibold text-indigo-700">RPC — Repayment Capacity (Rp)</label>
                    <input type="text" id="rpc" readonly value="<?= number_format((int)($existing['rpc'] ?? 0), 0, ',', '.') ?>" class="ipt bg-indigo-50 font-mono text-indigo-800 font-semibold">
                    <p class="text-xs text-gray-500 mt-1">= 75% × Laba Bersih</p>
                </div>
                <div>
                    <label class="lbl font-bold" id="ratio_rpc_label">Rasio RPC / Total Angsuran (kali)</label>
                    <input type="text" id="ratio_rpc" readonly
                           value="<?= esc(number_format((float)($existing['ratio_rpc'] ?? 0), 2, '.', '')) ?>"
                           class="ipt font-mono text-base font-bold">
                    <p class="text-xs text-gray-500 mt-1">= RPC ÷ (Angsuran Berjalan + Angsuran Baru) · min 1,5×</p>
                </div>
                <div>
                    <label class="lbl font-bold" id="idir_label">IDIR (%)</label>
                    <input type="number" id="idir" readonly value="<?= esc($existing['idir'] ?? 0) ?>" class="ipt font-mono text-base font-bold">
                    <p class="text-xs text-gray-500 mt-1">= (Angsuran Berjalan + Baru) ÷ Disposable Income × 100% (maks 60%)</p>
                </div>
            </div>

            <!-- Warning Box -->
            <div id="warning_box" class="hidden p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700 space-y-1">
            </div>
        </div>

        </fieldset>
        <?php if (! $readonly): ?>
        <div class="flex justify-end gap-2">
            <a href="<?= $backUrl ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan Lembar Analisa 1
            </button>
        </div>
        <?php endif; ?>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
.lbl { display: block; font-size: 0.7rem; font-weight: 600; color: #4b5563; margin-bottom: 0.2rem; text-transform: uppercase; letter-spacing: .04em; }
.req { color: #ef4444; }
.ipt { width: 100%; padding: 0.45rem 0.6rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.85rem; }
.ipt:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,.15); }
</style>
<script>
(function () {
    var fields = [
        'pendapatan_usaha','pendapatan_lainnya',
        'hpp_pembelian','biaya_ops_produk',
        'sewa_kontrak','gaji_pegawai','telepon_listrik','transportasi','pengeluaran_lainnya',
        'biaya_promosi','komisi_penjualan',
        'biaya_rumah_tangga','angsuran_berjalan','angsuran_baru'
    ];

    function val(name) {
        var el = document.querySelector('[name="' + name + '"]');
        return el ? (parseFloat(el.value) || 0) : 0;
    }
    function setField(id, v) {
        var el = document.getElementById(id);
        if (el) {
            var rounded = Math.round(v);
            el.value = rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    }

    function recalc() {
        var totalPendapatan      = val('pendapatan_usaha') + val('pendapatan_lainnya');
        var hpp                  = val('hpp_pembelian') + val('biaya_ops_produk');
        var labaKotor            = totalPendapatan - hpp;
        var totalBiayaOps        = val('sewa_kontrak') + val('gaji_pegawai') + val('telepon_listrik') + val('transportasi') + val('pengeluaran_lainnya');
        var totalBebanPemasaran  = val('biaya_promosi') + val('komisi_penjualan');
        var labaBersih           = labaKotor - totalBiayaOps - totalBebanPemasaran;
        var disposable           = labaBersih - val('biaya_rumah_tangga');
        var rpc                  = Math.round(labaBersih * 0.75);
        var totalAngsuran        = val('angsuran_berjalan') + val('angsuran_baru');
        var idir                 = disposable > 0 ? ((totalAngsuran / disposable) * 100) : 0;

        setField('total_pendapatan',     totalPendapatan);
        setField('hpp',                  hpp);
        setField('laba_kotor',           labaKotor);
        setField('total_biaya_ops',      totalBiayaOps);
        setField('total_beban_pemasaran',totalBebanPemasaran);
        setField('laba_bersih',          labaBersih);
        setField('disposable_income',    disposable);
        setField('rpc',                  rpc);

        var ratioRpc = totalAngsuran > 0 ? (rpc / totalAngsuran) : 0;

        var idirEl    = document.getElementById('idir');
        var ratioEl   = document.getElementById('ratio_rpc');
        var ratioLbl  = document.getElementById('ratio_rpc_label');

        if (idirEl) idirEl.value = idir.toFixed(2);
        if (ratioEl) {
            ratioEl.value = ratioRpc.toFixed(2);
            var ok = ratioRpc === 0 || ratioRpc >= 1.5;
            ratioEl.style.background = ok ? '#f0fdf4' : '#fef2f2';
            ratioEl.style.color      = ok ? '#15803d' : '#dc2626';
        }
        if (ratioLbl) ratioLbl.style.color = (ratioRpc > 0 && ratioRpc < 1.5) ? '#dc2626' : '#374151';

        var warnings = [];
        if (idir > 60) warnings.push('⚠️ IDIR ' + idir.toFixed(2) + '% melebihi batas 60%.');
        if (ratioRpc > 0 && ratioRpc < 1.5) warnings.push('⚠️ Rasio RPC/Total Angsuran = ' + ratioRpc.toFixed(2) + '× (minimum 1,5×).');

        var box = document.getElementById('warning_box');
        if (box) {
            if (warnings.length > 0) {
                box.innerHTML = warnings.map(function(w){ return '<p>' + w + '</p>'; }).join('');
                box.classList.remove('hidden');
            } else {
                box.classList.add('hidden');
            }
        }

        var idirLbl = document.getElementById('idir_label');
        if (idirLbl) idirLbl.style.color = idir > 60 ? '#dc2626' : '#374151';
        if (idirEl) {
            idirEl.style.background = idir > 60 ? '#fef2f2' : '#f0fdf4';
            idirEl.style.color      = idir > 60 ? '#dc2626' : '#15803d';
        }
    }

    document.querySelectorAll('.calc-field').forEach(function(el) {
        el.addEventListener('input', recalc);
    });

    recalc();
})();
</script>
<?= $this->endSection() ?>
