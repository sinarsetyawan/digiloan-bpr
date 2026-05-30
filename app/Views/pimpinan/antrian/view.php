<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$keuangan  = $summary['keuangan']  ?? null;
$kunjungan = $summary['kunjungan'] ?? null;
$fasilitas = $summary['fasilitas'] ?? [];
$agunanList= $summary['agunan']    ?? [];
$mak       = $summary['mak']       ?? null;
$plafondRek = (int) ($mak['plafond_direkomendasikan'] ?? 0);
$canDecide = $pengajuan['status'] === 'RECOMMENDED';

function rp(int $v): string { return 'Rp ' . number_format($v, 0, ',', '.'); }
?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto space-y-5">

    <!-- Header + Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="<?= base_url('pimpinan/antrian') ?>" class="text-sm text-gray-500 hover:text-primary-600">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Antrian
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-[11px] font-bold px-3 py-1.5 rounded-full <?= status_badge_class($pengajuan['status']) ?>">
                <?= esc($pengajuan['status']) ?>
            </span>
            <?php if ($canDecide): ?>
                <?php if (! $pin_exists): ?>
                <span class="text-xs text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-lg">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Set PIN dulu di <a href="<?= base_url('profil') ?>" class="underline">Profil</a>
                </span>
                <?php else: ?>
                <button onclick="openModal('modalApprove')" class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-1.5 rounded-lg">
                    <i class="fa-solid fa-circle-check mr-1"></i> Approve
                </button>
                <button onclick="openModal('modalReject')" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-1.5 rounded-lg">
                    <i class="fa-solid fa-circle-xmark mr-1"></i> Reject
                </button>
                <button onclick="openModal('modalReturn')" class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium px-4 py-1.5 rounded-lg">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Return
                </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Shortcut Kelengkapan Analisa -->
    <?php
        $l1ok  = $keuangan  !== null;
        $l2ok  = $kunjungan !== null;
        $agOk  = ! empty($agunanList);
        $makOk = ! empty($mak['rekomendasi_analis']);
    ?>
    <div class="bg-gradient-to-r from-primary-50 to-blue-50 border border-primary-100 rounded-xl p-4">
        <p class="text-xs font-bold text-primary-700 uppercase tracking-wider mb-3">Kelengkapan Analisa</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            <a href="<?= base_url('analis/keuangan/' . hid_encode((int)$pengajuan['id'])) ?>" class="flex items-center gap-2 px-3 py-2.5 border rounded-lg transition
                  <?= $l1ok ? 'bg-green-50 border-green-300 hover:bg-green-100' : 'bg-white border-gray-200 hover:bg-gray-50' ?>">
                <i class="fa-solid fa-calculator <?= $l1ok ? 'text-green-500' : 'text-gray-400' ?>"></i>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-700">Lembar 1</p>
                    <p class="text-[10px] <?= $l1ok ? 'text-green-600 font-semibold' : 'text-gray-400' ?>"><?= $l1ok ? '✓ Sudah diisi' : 'Belum diisi' ?></p>
                </div>
                <?php if ($l1ok): ?><i class="fa-solid fa-circle-check text-green-500 text-sm flex-shrink-0"></i><?php endif; ?>
            </a>
            <a href="<?= base_url('analis/kunjungan/' . hid_encode((int)$pengajuan['id'])) ?>" class="flex items-center gap-2 px-3 py-2.5 border rounded-lg transition
                  <?= $l2ok ? 'bg-green-50 border-green-300 hover:bg-green-100' : 'bg-white border-gray-200 hover:bg-gray-50' ?>">
                <i class="fa-solid fa-map-location-dot <?= $l2ok ? 'text-green-500' : 'text-gray-400' ?>"></i>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-700">Lembar 2</p>
                    <p class="text-[10px] <?= $l2ok ? 'text-green-600 font-semibold' : 'text-gray-400' ?>"><?= $l2ok ? '✓ Sudah diisi' : 'Belum diisi' ?></p>
                </div>
                <?php if ($l2ok): ?><i class="fa-solid fa-circle-check text-green-500 text-sm flex-shrink-0"></i><?php endif; ?>
            </a>
            <a href="<?= base_url('analis/agunan/' . hid_encode((int)$pengajuan['id'])) ?>" class="flex items-center gap-2 px-3 py-2.5 border rounded-lg transition
                  <?= $agOk ? 'bg-green-50 border-green-300 hover:bg-green-100' : 'bg-white border-gray-200 hover:bg-gray-50' ?>">
                <i class="fa-solid fa-building <?= $agOk ? 'text-green-500' : 'text-gray-400' ?>"></i>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-700">Agunan</p>
                    <p class="text-[10px] <?= $agOk ? 'text-green-600 font-semibold' : 'text-gray-400' ?>"><?= $agOk ? '✓ Sudah diisi' : 'Belum diisi' ?></p>
                </div>
                <?php if ($agOk): ?><i class="fa-solid fa-circle-check text-green-500 text-sm flex-shrink-0"></i><?php endif; ?>
            </a>
            <a href="<?= base_url('analis/mak/' . hid_encode((int)$pengajuan['id'])) ?>" class="flex items-center gap-2 px-3 py-2.5 border rounded-lg transition
                  <?= $makOk ? 'bg-emerald-50 border-emerald-300 hover:bg-emerald-100' : 'bg-white border-gray-200 hover:bg-gray-50' ?>">
                <i class="fa-solid fa-file-contract <?= $makOk ? 'text-emerald-500' : 'text-gray-400' ?>"></i>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-700">MAK</p>
                    <p class="text-[10px] <?= $makOk ? 'text-emerald-600 font-semibold' : 'text-gray-400' ?>"><?= $makOk ? '✓ Sudah diisi' : 'Belum diisi' ?></p>
                </div>
                <?php if ($makOk): ?><i class="fa-solid fa-circle-check text-emerald-500 text-sm flex-shrink-0"></i><?php endif; ?>
            </a>
        </div>
    </div>

    <!-- Data Debitur (sesuai pengajuan) -->
    <?php $snap = $debitur_snapshot ?? null; ?>
    <?php if ($snap): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between mb-3 gap-3">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Data Debitur</h3>
            <span class="text-[10px] text-amber-700 bg-amber-50 border border-amber-200 px-2 py-1 rounded-lg flex-shrink-0">
                <i class="fa-solid fa-clock-rotate-left mr-1"></i>Snapshot saat pengajuan dibuat/edit
            </span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-sm">
            <div><span class="text-xs text-gray-500 block">Nama Lengkap</span><span class="font-medium"><?= esc($snap['nama_lengkap'] ?? '—') ?></span></div>
            <div><span class="text-xs text-gray-500 block">NIK</span><span class="font-mono"><?= esc($snap['nik'] ?? $pengajuan['nik'] ?? '—') ?></span></div>
            <div><span class="text-xs text-gray-500 block">No. HP</span><?= esc($snap['no_hp'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">No. Telepon</span><?= esc($snap['no_telp'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Jenis Kelamin</span><?= ($snap['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($snap['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Tempat / Tgl Lahir</span><?= esc(($snap['tempat_lahir'] ?? '—') . ', ' . ($snap['tanggal_lahir'] ?? '')) ?></div>
            <div><span class="text-xs text-gray-500 block">Status Perkawinan</span><?= esc($snap['status_perkawinan'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Pendidikan</span><?= esc($snap['pendidikan'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Nama Ibu Kandung</span><?= esc($snap['nama_ibu'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Status Tempat Tinggal</span><?= esc($snap['status_tempat_tinggal'] ?? '—') ?></div>
            <div class="md:col-span-3"><span class="text-xs text-gray-500 block">Alamat</span><?= esc($snap['alamat'] ?? '—') ?></div>
        </div>

        <?php if (! empty($snap['pasangan'])): ?>
        <div class="mt-5 pt-4 border-t border-gray-100">
            <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-3">Data Pasangan</p>
            <div class="space-y-3">
                <?php foreach ($snap['pasangan'] as $p): ?>
                <div class="border border-gray-100 rounded-lg p-3 grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                    <div><span class="text-xs text-gray-500 block">Nama</span><?= esc($p['nama'] ?? '—') ?></div>
                    <div><span class="text-xs text-gray-500 block">NIK</span><span class="font-mono"><?= esc($p['nik_pasangan'] ?? '—') ?></span></div>
                    <div><span class="text-xs text-gray-500 block">No. HP</span><?= esc($p['no_hp'] ?? '—') ?></div>
                    <div><span class="text-xs text-gray-500 block">Tempat/Tgl Lahir</span><?= esc(($p['tempat_lahir'] ?? '—') . ', ' . ($p['tanggal_lahir'] ?? '')) ?></div>
                    <div class="md:col-span-2"><span class="text-xs text-gray-500 block">Alamat</span><?= esc($p['alamat'] ?? '—') ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Data Pengajuan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Data Pengajuan</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
            <div><span class="text-xs text-gray-500 block">No. Aplikasi</span><b class="font-mono"><?= esc($pengajuan['no_aplikasi'] ?? '—') ?></b></div>
            <?php if (! $snap): ?>
            <div><span class="text-xs text-gray-500 block">Debitur</span><?= esc($pengajuan['debitur_nama'] ?? '—') ?></div>
            <?php endif; ?>
            <div><span class="text-xs text-gray-500 block">Cabang</span><?= esc($pengajuan['kode_cabang'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Produk</span><?= esc($pengajuan['produk_kode'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Plafond Diajukan</span><b class="font-mono"><?= rp((int) ($pengajuan['plafond_diajukan'] ?? 0)) ?></b></div>
            <div><span class="text-xs text-gray-500 block">Tenor</span><?= (int) ($pengajuan['tenor_bulan'] ?? 0) ?> bulan</div>
            <div><span class="text-xs text-gray-500 block">Tujuan</span><?= esc($pengajuan['tujuan_kredit'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Submitted ke Pimpinan</span><?= esc($mak['submitted_at'] ?? '—') ?></div>
        </div>
    </div>

    <!-- Ringkasan Keuangan + Rasio -->
    <?php if ($keuangan): ?>
    <div id="keuangan" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Analisa Keuangan</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
            <div><span class="text-xs text-gray-500 block">Total Pendapatan</span><?= rp((int) $keuangan['total_pendapatan']) ?></div>
            <div><span class="text-xs text-gray-500 block">HPP</span><?= rp((int) $keuangan['hpp']) ?></div>
            <div><span class="text-xs text-gray-500 block">Laba Kotor</span><?= rp((int) $keuangan['laba_kotor']) ?></div>
            <div><span class="text-xs text-gray-500 block font-semibold">Laba Bersih</span><b><?= rp((int) $keuangan['laba_bersih']) ?></b></div>
            <div><span class="text-xs text-gray-500 block">Disposable Income</span><?= rp((int) $keuangan['disposable_income']) ?></div>
            <div><span class="text-xs text-gray-500 block">RPC</span><?= rp((int) $keuangan['rpc']) ?></div>
            <?php $idir = (float) $keuangan['idir']; ?>
            <div class="md:col-span-2 px-3 py-2 rounded-lg <?= $idir > 60 ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' ?>">
                <span class="text-xs block font-semibold">IDIR</span>
                <b class="text-base"><?= number_format($idir, 2, ',', '.') ?>%</b>
                <span class="text-xs ml-1"><?= $idir > 60 ? '⚠️ Melebihi 60%' : '✅ OK' ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Ringkasan Kunjungan -->
    <?php if ($kunjungan): ?>
    <div id="kunjungan" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Analisa Kunjungan & Rekomendasi</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm mb-3">
            <div><span class="text-xs text-gray-500 block">Nama Usaha</span><?= esc($kunjungan['nama_usaha'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Bidang</span><?= esc($kunjungan['bidang_usaha'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Lama Usaha</span><?= (int) ($kunjungan['lama_usaha_tahun'] ?? 0) ?> thn <?= (int) ($kunjungan['lama_usaha_bulan'] ?? 0) ?> bln</div>
            <div><span class="text-xs text-gray-500 block">Total Angsuran Berjalan</span><b class="font-mono"><?= rp((int) ($kunjungan['total_angsuran_berjalan'] ?? 0)) ?></b></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm bg-primary-50 rounded-lg p-3">
            <div><span class="text-xs text-gray-500 block">Plafond Rekomendasi</span><b class="font-mono text-primary-800"><?= rp($plafondRek) ?></b></div>
            <div><span class="text-xs text-gray-500 block">Bunga/Tahun</span><?= number_format((float) ($kunjungan['bunga_tahun'] ?? 0), 2, ',', '.') ?>%</div>
            <div><span class="text-xs text-gray-500 block">Tenor</span><?= (int) ($kunjungan['tenor_rekomendasi'] ?? 0) ?> bulan</div>
            <div><span class="text-xs text-gray-500 block">Angsuran/bulan</span><b class="font-mono"><?= rp((int) ($kunjungan['angsuran_per_bulan'] ?? 0)) ?></b></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Agunan -->
    <?php if (! empty($agunanList)): ?>
    <div id="agunan" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Agunan</h3>
        <div class="space-y-1">
            <?php $totalTaksasi = 0; foreach ($agunanList as $a): $totalTaksasi += (int) $a['nilai_taksasi']; ?>
            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0 text-sm">
                <span><?= esc($a['jenis_agunan']) ?></span>
                <span class="font-mono text-gray-800"><?= rp((int) $a['nilai_taksasi']) ?></span>
            </div>
            <?php endforeach; ?>
            <div class="flex items-center justify-between pt-2 text-sm font-bold">
                <span>Total Nilai Taksasi</span>
                <span class="font-mono text-amber-700"><?= rp($totalTaksasi) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Rekomendasi Analis (read-only) -->
    <?php if ($mak): ?>
    <div id="mak" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Rekomendasi Analis</h3>
        <div class="text-sm space-y-3">
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase mb-1">Rekomendasi</p>
                <p class="whitespace-pre-line text-gray-800"><?= esc($mak['rekomendasi_analis'] ?? '—') ?></p>
            </div>
            <?php if (! empty($mak['catatan_syarat'])): ?>
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase mb-1">Catatan / Syarat</p>
                <p class="whitespace-pre-line text-gray-800"><?= esc($mak['catatan_syarat']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Riwayat Keputusan Pimpinan -->
    <?php if (! empty($keputusan_history)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Riwayat Keputusan</h3>
        <div class="space-y-2">
            <?php foreach ($keputusan_history as $kp): ?>
            <div class="border border-gray-100 rounded-lg p-3 text-sm">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full
                            <?= match($kp['keputusan']) {
                                'APPROVED' => 'bg-green-100 text-green-700',
                                'REJECTED' => 'bg-red-100 text-red-700',
                                'RETURN'   => 'bg-amber-100 text-amber-700',
                                default    => 'bg-gray-100 text-gray-600',
                            } ?>"><?= esc($kp['keputusan']) ?></span>
                        <span class="text-xs text-gray-500"><?= esc($kp['pimpinan_nama'] ?? '—') ?></span>
                    </div>
                    <span class="text-xs text-gray-400"><?= esc($kp['tgl_keputusan']) ?></span>
                </div>
                <?php if ((int) $kp['nominal_disetujui'] > 0): ?>
                <p class="text-xs">Nominal Disetujui: <b class="font-mono"><?= rp((int) $kp['nominal_disetujui']) ?></b></p>
                <?php endif; ?>
                <?php if (! empty($kp['alasan'])): ?>
                <p class="text-xs text-gray-600 italic mt-1">"<?= esc($kp['alasan']) ?>"</p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ════ MODAL APPROVE ════ -->
<?php if ($canDecide && $pin_exists): ?>
<div id="modalApprove" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">Setujui Pengajuan</h3>
        <p class="text-xs text-gray-500 mb-4">Tanda tangan digital dengan PIN Anda. Plafond rekomendasi Analis: <b class="font-mono"><?= rp($plafondRek) ?></b></p>
        <form action="<?= base_url('pimpinan/antrian/approve/' . hid_encode((int)$pengajuan['id'])) ?>" method="post">
            <?= csrf_field() ?>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nominal Disetujui (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none">Rp</span>
                        <input type="text" inputmode="numeric" data-ribuan data-target="#nominal_disetujui"
                               value="<?= $plafondRek ?>" placeholder="0"
                               class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm font-mono focus:border-primary-500">
                        <input type="hidden" name="nominal_disetujui" id="nominal_disetujui" value="<?= $plafondRek ?>">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">Maksimal: <?= rp($plafondRek) ?> (sesuai rekomendasi Analis)</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Tambahan</label>
                    <textarea name="catatan_tambahan" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">PIN Tanda Tangan (6 digit) <span class="text-red-500">*</span></label>
                    <input type="password" name="pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" required autocomplete="off"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm tracking-widest font-mono focus:border-primary-500">
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" onclick="closeModal('modalApprove')" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                    <i class="fa-solid fa-circle-check mr-1"></i> Setujui
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ════ MODAL REJECT ════ -->
<div id="modalReject" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">Tolak Pengajuan</h3>
        <p class="text-xs text-gray-500 mb-4">Penolakan bersifat final. Wajib cantumkan alasan.</p>
        <form action="<?= base_url('pimpinan/antrian/reject/' . hid_encode((int)$pengajuan['id'])) ?>" method="post">
            <?= csrf_field() ?>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                    <textarea name="alasan" rows="4" required minlength="10" placeholder="Tuliskan alasan penolakan secara jelas..."
                              class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-red-500"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">PIN Tanda Tangan (6 digit) <span class="text-red-500">*</span></label>
                    <input type="password" name="pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" required autocomplete="off"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm tracking-widest font-mono focus:border-red-500">
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" onclick="closeModal('modalReject')" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                    <i class="fa-solid fa-circle-xmark mr-1"></i> Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ════ MODAL RETURN ════ -->
<div id="modalReturn" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">Kembalikan ke Analis</h3>
        <p class="text-xs text-gray-500 mb-4">Pengajuan akan kembali ke Analis untuk direvisi. Tidak perlu PIN.</p>
        <form action="<?= base_url('pimpinan/antrian/return/' . hid_encode((int)$pengajuan['id'])) ?>" method="post">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan untuk Analis <span class="text-red-500">*</span></label>
                <textarea name="catatan" rows="4" required minlength="10" placeholder="Apa yang perlu diperbaiki/dilengkapi oleh Analis..."
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-amber-500"></textarea>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" onclick="closeModal('modalReturn')" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium px-5 py-2 rounded-lg">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Kembalikan
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openModal(id)  { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
<?= $this->endSection() ?>
