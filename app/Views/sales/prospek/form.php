<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto">

    <form action="<?= $pengajuan ? base_url('sales/prospek/update/' . hid_encode((int)$pengajuan['id'])) : base_url('sales/prospek/store') ?>" method="post" class="space-y-5">
        <?= csrf_field() ?>
        <input type="hidden" name="debitur_id" value="<?= esc($debitur['id']) ?>">

        <!-- Data Debitur (lokal per pengajuan) -->
        <?php $snap = $debitur_snapshot ?? $debitur; ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Data Debitur</h2>
                    <p class="text-xs text-gray-500 mt-0.5">NIK: <span class="font-mono"><?= esc($debitur['nik']) ?></span></p>
                </div>
                <span class="text-[10px] text-amber-700 bg-amber-50 border border-amber-200 px-2 py-1 rounded-lg">
                    <i class="fa-solid fa-circle-info mr-1"></i>Perubahan di sini hanya berlaku untuk pengajuan ini, data master debitur tidak berubah.
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="<?= esc(old('nama_lengkap', $snap['nama_lengkap'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="<?= esc(old('no_hp', $snap['no_hp'] ?? '')) ?>" pattern="[0-9]{8,14}" minlength="8" maxlength="14" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" value="<?= esc(old('no_telp', $snap['no_telp'] ?? '')) ?>" pattern="[0-9]{8,14}" minlength="8" maxlength="14" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500"><?= esc(old('alamat', $snap['alamat'] ?? '')) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="L" <?= (old('jenis_kelamin', $snap['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= (old('jenis_kelamin', $snap['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" value="<?= esc(old('tempat_lahir', $snap['tempat_lahir'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir', $snap['tanggal_lahir'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Perkawinan</label>
                    <select name="status_perkawinan" id="statusPerkawinan" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <?php foreach (['Belum Kawin', 'Kawin', 'Cerai'] as $s): ?>
                        <option value="<?= $s ?>" <?= (old('status_perkawinan', $snap['status_perkawinan'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Pendidikan</label>
                    <select name="pendidikan" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach (['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $p): ?>
                        <option value="<?= $p ?>" <?= (old('pendidikan', $snap['pendidikan'] ?? '') === $p) ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Ibu Kandung</label>
                    <input type="text" name="nama_ibu" value="<?= esc(old('nama_ibu', $snap['nama_ibu'] ?? '')) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Tempat Tinggal</label>
                    <select name="status_tempat_tinggal" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Milik Sendiri', 'Sewa', 'Kontrak', 'Lainnya'] as $s): ?>
                        <option value="<?= $s ?>" <?= (old('status_tempat_tinggal', $snap['status_tempat_tinggal'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Data Pasangan (muncul saat Kawin) -->
        <?php $snapPasangan = $snap['pasangan'] ?? []; ?>
        <div id="pasanganBox" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4 <?= (old('status_perkawinan', $snap['status_perkawinan'] ?? '') === 'Kawin') ? '' : 'hidden' ?>">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Data Pasangan</h2>
                    <p class="text-xs text-gray-500">Maks 2 pasangan. Hanya tampil saat status "Kawin".</p>
                </div>
                <button type="button" id="addPasanganBtn" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah
                </button>
            </div>
            <div id="pasanganList" class="space-y-3">
                <?php foreach ($snapPasangan as $i => $p): ?>
                <div class="pasangan-row border border-gray-200 rounded-lg p-3 grid grid-cols-1 md:grid-cols-3 gap-3 relative">
                    <button type="button" class="absolute top-2 right-2 text-red-500 hover:bg-red-50 w-6 h-6 rounded text-xs remove-pasangan"><i class="fa-solid fa-xmark"></i></button>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pasangan</label>
                        <input type="text" name="pasangan[<?= $i ?>][nama]" value="<?= esc($p['nama'] ?? '') ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK Pasangan</label>
                        <input type="text" name="pasangan[<?= $i ?>][nik_pasangan]" value="<?= esc($p['nik_pasangan'] ?? '') ?>" maxlength="16" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                        <input type="text" name="pasangan[<?= $i ?>][no_hp]" value="<?= esc($p['no_hp'] ?? '') ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label>
                        <input type="text" name="pasangan[<?= $i ?>][tempat_lahir]" value="<?= esc($p['tempat_lahir'] ?? '') ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Lahir</label>
                        <input type="date" name="pasangan[<?= $i ?>][tanggal_lahir]" value="<?= esc($p['tanggal_lahir'] ?? '') ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label>
                        <input type="text" name="pasangan[<?= $i ?>][alamat]" value="<?= esc($p['alamat'] ?? '') ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                </div>
                <?php endforeach; ?>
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

<?= $this->section('scripts') ?>
<script>
(function () {
    const statusSel  = document.getElementById('statusPerkawinan');
    const pasanganBx = document.getElementById('pasanganBox');
    const list       = document.getElementById('pasanganList');
    const addBtn     = document.getElementById('addPasanganBtn');

    if (!statusSel) return;

    function toggleBox() {
        pasanganBx.classList.toggle('hidden', statusSel.value !== 'Kawin');
    }
    statusSel.addEventListener('change', toggleBox);

    function rowHTML(idx) {
        return `<div class="pasangan-row border border-gray-200 rounded-lg p-3 grid grid-cols-1 md:grid-cols-3 gap-3 relative">
            <button type="button" class="absolute top-2 right-2 text-red-500 hover:bg-red-50 w-6 h-6 rounded text-xs remove-pasangan"><i class="fa-solid fa-xmark"></i></button>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pasangan</label><input type="text" name="pasangan[${idx}][nama]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">NIK Pasangan</label><input type="text" name="pasangan[${idx}][nik_pasangan]" maxlength="16" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm font-mono"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label><input type="text" name="pasangan[${idx}][no_hp]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label><input type="text" name="pasangan[${idx}][tempat_lahir]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Lahir</label><input type="date" name="pasangan[${idx}][tanggal_lahir]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label><input type="text" name="pasangan[${idx}][alamat]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
        </div>`;
    }

    addBtn.addEventListener('click', function () {
        const rows = list.querySelectorAll('.pasangan-row').length;
        if (rows >= 2) { alert('Maksimum 2 pasangan.'); return; }
        const wrap = document.createElement('div');
        wrap.innerHTML = rowHTML(rows);
        list.appendChild(wrap.firstElementChild);
    });

    list.addEventListener('click', function (e) {
        if (e.target.closest('.remove-pasangan')) {
            e.target.closest('.pasangan-row').remove();
        }
    });
})();
</script>
<?= $this->endSection() ?>
