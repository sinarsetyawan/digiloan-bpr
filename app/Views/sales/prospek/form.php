<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto">

    <form action="<?= $pengajuan ? base_url('sales/prospek/update/' . hid_encode((int)$pengajuan['id'])) : base_url('sales/prospek/store') ?>" method="post" class="space-y-5">
        <?= csrf_field() ?>
        <input type="hidden" name="debitur_id" value="<?= esc($debitur['id']) ?>">

        <!-- Debitur Info -->
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-center gap-3">
            <i class="fa-solid fa-user-circle text-blue-500 text-2xl"></i>
            <div class="flex-1">
                <p class="text-xs text-blue-600 font-semibold uppercase">Debitur</p>
                <p class="font-medium text-gray-800"><?= esc($debitur['nama_lengkap']) ?></p>
                <p class="text-xs text-gray-500 font-mono">NIK: <?= esc($debitur['nik']) ?> · HP: <?= esc($debitur['no_hp']) ?></p>
            </div>
        </div>

        <!-- Data Pengajuan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800">Data Pengajuan Kredit</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Cabang</label>
                    <?php
                        $sessionCabangId = (int) session('cabang_id');
                        $cabangLabel = '—';
                        foreach ($cabangs as $c) {
                            if ((int) $c['id'] === $sessionCabangId) {
                                $cabangLabel = esc($c['kode_cabang']) . ' — ' . esc($c['nama_cabang']);
                                break;
                            }
                        }
                    ?>
                    <input type="hidden" name="cabang_id" value="<?= $sessionCabangId ?>">
                    <div class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm bg-gray-50 text-gray-700"><?= $cabangLabel ?></div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Produk Kredit <span class="text-red-500">*</span></label>
                    <select name="produk_kredit_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach ($produks as $p): ?>
                        <option value="<?= $p['id'] ?>" data-plafond="<?= $p['plafond_max'] ?>" data-tenor="<?= $p['tenor_max_bulan'] ?>" <?= ((int) old('produk_kredit_id', $pengajuan['produk_kredit_id'] ?? 0) === (int) $p['id']) ? 'selected' : '' ?>>
                            <?= esc($p['kode']) ?> — <?= esc($p['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Plafond Diajukan (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none">Rp</span>
                        <input type="text" id="plafond_display" inputmode="numeric"
                               data-ribuan data-target="#plafond_diajukan"
                               value="<?= esc(old('plafond_diajukan', $pengajuan['plafond_diajukan'] ?? '')) ?>"
                               placeholder="0"
                               class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <input type="hidden" name="plafond_diajukan" id="plafond_diajukan"
                               value="<?= esc(old('plafond_diajukan', $pengajuan['plafond_diajukan'] ?? '')) ?>">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tenor (bulan) <span class="text-red-500">*</span></label>
                    <input type="number" name="tenor_bulan" value="<?= esc(old('tenor_bulan', $pengajuan['tenor_bulan'] ?? '12')) ?>" min="1" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tujuan Kredit <span class="text-red-500">*</span></label>
                    <select name="tujuan_kredit" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="Modal Usaha" <?= (old('tujuan_kredit', $pengajuan['tujuan_kredit'] ?? 'Modal Usaha') === 'Modal Usaha') ? 'selected' : '' ?>>Modal Usaha</option>
                        <option value="Investasi" <?= (old('tujuan_kredit', $pengajuan['tujuan_kredit'] ?? '') === 'Investasi') ? 'selected' : '' ?>>Investasi</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Narasi Tujuan Penggunaan</label>
                    <textarea name="narasi_tujuan" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500"><?= esc(old('narasi_tujuan', $pengajuan['narasi_tujuan'] ?? '')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Emergency Contact -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800">Kontak Darurat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kontak <span class="text-red-500">*</span></label>
                    <input type="text" name="ec_nama" value="<?= esc(old('ec_nama', $emergency['nama'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Kontak <span class="text-red-500">*</span></label>
                    <input type="text" name="ec_no_hp" value="<?= esc(old('ec_no_hp', $emergency['no_hp'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Kontak</label>
                    <input type="text" name="ec_alamat" value="<?= esc(old('ec_alamat', $emergency['alamat'] ?? '')) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Hubungan <span class="text-red-500">*</span></label>
                    <select name="ec_hubungan" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <?php foreach (['Keluarga', 'Rekan', 'Lainnya'] as $h): ?>
                        <option value="<?= $h ?>" <?= (old('ec_hubungan', $emergency['hubungan'] ?? 'Keluarga') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <a href="<?= base_url('sales/prospek') ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan Pengajuan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
