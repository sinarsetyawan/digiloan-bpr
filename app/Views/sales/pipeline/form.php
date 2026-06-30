<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto">

    <form action="<?= $debitur ? base_url('sales/pipeline/update/' . hid_encode((int)$debitur['id'])) : base_url('sales/pipeline/store') ?>" method="post" class="space-y-5">
        <?= csrf_field() ?>

        <!-- ── Data Identitas ── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800">Data Identitas Debitur</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">NIK (16 digit) <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" value="<?= esc(old('nik', $debitur['nik'] ?? '')) ?>" pattern="[0-9]{16}" maxlength="16" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm font-mono focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. KK</label>
                    <input type="text" name="no_kk" value="<?= esc(old('no_kk', $debitur['no_kk'] ?? '')) ?>" pattern="[0-9]{16}" maxlength="16" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm font-mono focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="<?= esc(old('nama_lengkap', $debitur['nama_lengkap'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Klasifikasi Debitur</label>
                    <select name="klasifikasi_debitur" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach (['New Debitur', 'Eksisting Debitur', 'Repeat Debitur'] as $kd): ?>
                        <option value="<?= $kd ?>" <?= (old('klasifikasi_debitur', $debitur['klasifikasi_debitur'] ?? '') === $kd) ? 'selected' : '' ?>><?= $kd ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Lengkap (sesuai KTP) <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500"><?= esc(old('alamat', $debitur['alamat'] ?? '')) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" value="<?= esc(old('no_telp', $debitur['no_telp'] ?? '')) ?>" pattern="[0-9]{8,14}" minlength="8" maxlength="14" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="<?= esc(old('no_hp', $debitur['no_hp'] ?? '')) ?>" pattern="[0-9]{8,14}" minlength="8" maxlength="14" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="L" <?= (old('jenis_kelamin', $debitur['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= (old('jenis_kelamin', $debitur['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" value="<?= esc(old('tempat_lahir', $debitur['tempat_lahir'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir', $debitur['tanggal_lahir'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Perkawinan</label>
                    <select name="status_perkawinan" id="statusPerkawinan" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <?php foreach (['Belum Kawin', 'Kawin', 'Cerai'] as $s): ?>
                        <option value="<?= $s ?>" <?= (old('status_perkawinan', $debitur['status_perkawinan'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Pendidikan</label>
                    <select name="pendidikan" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach (['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $p): ?>
                        <option value="<?= $p ?>" <?= (old('pendidikan', $debitur['pendidikan'] ?? '') === $p) ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Ibu Kandung</label>
                    <input type="text" name="nama_ibu" value="<?= esc(old('nama_ibu', $debitur['nama_ibu'] ?? '')) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Tempat Tinggal</label>
                    <select name="status_tempat_tinggal" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="">— Pilih —</option>
                        <?php foreach (['Milik Sendiri', 'Sewa', 'Kontrak', 'Lainnya'] as $s): ?>
                        <option value="<?= $s ?>" <?= (old('status_tempat_tinggal', $debitur['status_tempat_tinggal'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- ── Data Usaha ── -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800">Data Usaha</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Usaha (Master)</label>
                    <select name="jenis_usaha_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                        <option value="">— Pilih atau isi manual di kolom kanan —</option>
                        <?php foreach ($jenisUsaha as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= ((int) old('jenis_usaha_id', $debitur['jenis_usaha_id'] ?? 0) === (int) $j['id']) ? 'selected' : '' ?>><?= esc($j['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Atau ketik manual</label>
                    <input type="text" name="jenis_usaha_text" value="<?= esc(old('jenis_usaha_text', $debitur['jenis_usaha_text'] ?? '')) ?>" placeholder="Deskripsi usaha bebas" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Tempat Usaha</label>
                    <textarea name="alamat_usaha" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500"><?= esc(old('alamat_usaha', $debitur['alamat_usaha'] ?? '')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── Alamat (Wilayah) ── -->
        <?php
            $wilayahNama = $wilayahNama ?? [];
            // Render satu blok alamat (KTP / domisili) dengan dropdown berjenjang.
            $renderAlamatBlok = function (string $prefix, string $judul) use ($debitur, $provinsi, $wilayahNama) {
                $val = fn ($f) => esc(old($prefix . '_' . $f, $debitur[$prefix . '_' . $f] ?? ''));
                $kotaCode = old($prefix . '_kota', $debitur[$prefix . '_kota'] ?? '');
                $kecCode  = old($prefix . '_kecamatan', $debitur[$prefix . '_kecamatan'] ?? '');
                $kelCode  = old($prefix . '_kelurahan', $debitur[$prefix . '_kelurahan'] ?? '');
                $provCode = old($prefix . '_provinsi', $debitur[$prefix . '_provinsi'] ?? '');
        ?>
        <div class="space-y-3 alamat-blok" data-prefix="<?= $prefix ?>">
            <h3 class="text-sm font-semibold text-gray-700"><?= esc($judul) ?></h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jalan / Perumahan / RT-RW</label>
                    <textarea name="<?= $prefix ?>_jalan" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500"><?= $val('jalan') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Provinsi</label>
                    <select name="<?= $prefix ?>_provinsi" id="<?= $prefix ?>_provinsi" data-role="provinsi" data-searchable class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih Provinsi —</option>
                        <?php foreach ($provinsi as $p): ?>
                        <option value="<?= esc($p['code']) ?>" <?= ($provCode === $p['code']) ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kota / Kabupaten</label>
                    <select name="<?= $prefix ?>_kota" id="<?= $prefix ?>_kota" data-role="kota" data-searchable data-selected="<?= esc($kotaCode) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih —</option>
                        <?php if ($kotaCode !== ''): ?><option value="<?= esc($kotaCode) ?>" selected><?= esc($wilayahNama[$kotaCode] ?? $kotaCode) ?></option><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kecamatan</label>
                    <select name="<?= $prefix ?>_kecamatan" id="<?= $prefix ?>_kecamatan" data-role="kecamatan" data-searchable data-selected="<?= esc($kecCode) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih —</option>
                        <?php if ($kecCode !== ''): ?><option value="<?= esc($kecCode) ?>" selected><?= esc($wilayahNama[$kecCode] ?? $kecCode) ?></option><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kelurahan / Desa</label>
                    <select name="<?= $prefix ?>_kelurahan" id="<?= $prefix ?>_kelurahan" data-role="kelurahan" data-searchable data-selected="<?= esc($kelCode) ?>" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:border-primary-500">
                        <option value="">— Pilih —</option>
                        <?php if ($kelCode !== ''): ?><option value="<?= esc($kelCode) ?>" selected><?= esc($wilayahNama[$kelCode] ?? $kelCode) ?></option><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Pos</label>
                    <input type="text" name="<?= $prefix ?>_kodepos" value="<?= $val('kodepos') ?>" maxlength="5" pattern="[0-9]{5}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500">
                </div>
            </div>
        </div>
        <?php }; ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800">Alamat</h2>
            <?php $renderAlamatBlok('ktp', 'Alamat Sesuai KTP'); ?>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                <input type="checkbox" id="samaDenganKtp" class="rounded border-gray-300">
                <label for="samaDenganKtp" class="text-xs text-gray-600">Alamat domisili sama dengan KTP</label>
            </div>
            <div id="domPreview" class="hidden rounded-lg border border-dashed border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600">
                <span class="block text-xs font-semibold text-gray-500 mb-0.5">Alamat Tinggal / Domisili (mengikuti KTP)</span>
                <span class="dom-preview-text">—</span>
            </div>
            <?php $renderAlamatBlok('dom', 'Alamat Tinggal / Domisili'); ?>
        </div>

        <!-- ── Data Pasangan ── -->
        <div id="pasanganBox" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4 <?= (old('status_perkawinan', $debitur['status_perkawinan'] ?? '') === 'Kawin') ? '' : 'hidden' ?>">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Data Pasangan</h2>
                    <p class="text-xs text-gray-500">Maks 2 pasangan (A-14). Hanya tampil saat status "Kawin".</p>
                </div>
                <button type="button" id="addPasanganBtn" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah
                </button>
            </div>

            <div id="pasanganList" class="space-y-3">
                <?php foreach ($pasangan as $i => $p): ?>
                <div class="pasangan-row border border-gray-200 rounded-lg p-3 grid grid-cols-1 md:grid-cols-3 gap-3 relative">
                    <button type="button" class="absolute top-2 right-2 text-red-500 hover:bg-red-50 w-6 h-6 rounded text-xs remove-pasangan"><i class="fa-solid fa-xmark"></i></button>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pasangan</label>
                        <input type="text" name="pasangan[<?= $i ?>][nama]" value="<?= esc($p['nama']) ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK Pasangan</label>
                        <input type="text" name="pasangan[<?= $i ?>][nik_pasangan]" value="<?= esc($p['nik_pasangan']) ?>" maxlength="16" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                        <input type="text" name="pasangan[<?= $i ?>][no_hp]" value="<?= esc($p['no_hp']) ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label>
                        <input type="text" name="pasangan[<?= $i ?>][tempat_lahir]" value="<?= esc($p['tempat_lahir']) ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Lahir</label>
                        <input type="date" name="pasangan[<?= $i ?>][tanggal_lahir]" value="<?= esc($p['tanggal_lahir']) ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label>
                        <input type="text" name="pasangan[<?= $i ?>][alamat]" value="<?= esc($p['alamat']) ?>" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <a href="<?= base_url('sales/pipeline') ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function() {
    const statusSel  = document.getElementById('statusPerkawinan');
    const pasanganBx = document.getElementById('pasanganBox');
    const list       = document.getElementById('pasanganList');
    const addBtn     = document.getElementById('addPasanganBtn');

    function applyRequired() {
        const kawin = statusSel.value === 'Kawin';
        const firstNama = list.querySelector('.pasangan-row input[name$="[nama]"]');
        if (firstNama) firstNama.required = kawin;
    }
    function toggleBox() {
        if (statusSel.value === 'Kawin') {
            pasanganBx.classList.remove('hidden');
            // pastikan minimal 1 baris pasangan tersedia
            if (!list.querySelector('.pasangan-row')) {
                const wrap = document.createElement('div');
                wrap.innerHTML = rowHTML(0);
                list.appendChild(wrap.firstElementChild);
            }
        } else {
            pasanganBx.classList.add('hidden');
        }
        applyRequired();
    }
    statusSel.addEventListener('change', toggleBox);

    function rowHTML(idx) {
        return `
        <div class="pasangan-row border border-gray-200 rounded-lg p-3 grid grid-cols-1 md:grid-cols-3 gap-3 relative">
            <button type="button" class="absolute top-2 right-2 text-red-500 hover:bg-red-50 w-6 h-6 rounded text-xs remove-pasangan"><i class="fa-solid fa-xmark"></i></button>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pasangan</label><input type="text" name="pasangan[${idx}][nama]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">NIK Pasangan</label><input type="text" name="pasangan[${idx}][nik_pasangan]" maxlength="16" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm font-mono"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label><input type="text" name="pasangan[${idx}][no_hp]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label><input type="text" name="pasangan[${idx}][tempat_lahir]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Lahir</label><input type="date" name="pasangan[${idx}][tanggal_lahir]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
            <div><label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label><input type="text" name="pasangan[${idx}][alamat]" class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm"></div>
        </div>`;
    }

    addBtn.addEventListener('click', function() {
        const rows = list.querySelectorAll('.pasangan-row').length;
        if (rows >= 2) { alert('Maksimum 2 pasangan.'); return; }
        const wrap = document.createElement('div');
        wrap.innerHTML = rowHTML(rows);
        list.appendChild(wrap.firstElementChild);
    });

    list.addEventListener('click', function(e) {
        if (e.target.closest('.remove-pasangan')) {
            e.target.closest('.pasangan-row').remove();
        }
    });

    applyRequired(); // status awal (mis. saat edit debitur "Kawin")
})();

</script>
<script src="<?= base_url('assets/custom/searchable-select.js') ?>"></script>
<script>
// ── Cascading wilayah (searchable) + domisili = KTP preview ──────
(function () {
    const KOTA = '<?= base_url('wilayah/kota') ?>';
    const KEC  = '<?= base_url('wilayah/kecamatan') ?>';
    const KEL  = '<?= base_url('wilayah/kelurahan') ?>';

    function fill(select, items, selectedCode) {
        select.innerHTML = '<option value="">— Pilih —</option>';
        items.forEach(function (it) {
            const opt = document.createElement('option');
            opt.value = it.code;
            opt.textContent = it.nama;
            if (it.code === selectedCode) opt.selected = true;
            select.appendChild(opt);
        });
        if (window.SearchableSelect) SearchableSelect.refresh(select);
    }
    function reset(select) {
        if (!select) return;
        select.innerHTML = '<option value="">— Pilih —</option>';
        select.dataset.selected = '';
        if (window.SearchableSelect) SearchableSelect.refresh(select);
    }
    async function load(url, target) {
        const res = await fetch(url);
        fill(target, await res.json(), target.dataset.selected || '');
    }

    document.querySelectorAll('.alamat-blok').forEach(function (blok) {
        const p    = blok.dataset.prefix;
        const prov = document.getElementById(p + '_provinsi');
        const kota = document.getElementById(p + '_kota');
        const kec  = document.getElementById(p + '_kecamatan');
        const kel  = document.getElementById(p + '_kelurahan');

        prov.addEventListener('change', function () {
            reset(kec); reset(kel);
            if (prov.value) load(KOTA + '/' + prov.value, kota);
            else reset(kota);
        });
        kota.addEventListener('change', function () {
            reset(kel);
            if (kota.value) load(KEC + '/' + kota.value, kec);
            else reset(kec);
        });
        kec.addEventListener('change', function () {
            if (kec.value) load(KEL + '/' + kec.value, kel);
            else reset(kel);
        });
    });

    async function chainInit(p) {
        const prov = document.getElementById(p + '_provinsi');
        const kota = document.getElementById(p + '_kota');
        const kec  = document.getElementById(p + '_kecamatan');
        const kel  = document.getElementById(p + '_kelurahan');
        if (!prov || !prov.value) return;
        await load(KOTA + '/' + prov.value, kota);
        if (!kota.value) return;
        await load(KEC + '/' + kota.value, kec);
        if (!kec.value) return;
        await load(KEL + '/' + kec.value, kel);
    }

    // ── Domisili = KTP (preview tanpa query ulang) ──
    const cb      = document.getElementById('samaDenganKtp');
    const domBlok = document.querySelector('.alamat-blok[data-prefix="dom"]');
    const preview = document.getElementById('domPreview');
    const ROLES   = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];
    const TEXTS   = ['kodepos', 'jalan'];
    let hiddenInputs = [];

    function ktpVal(name) { const el = document.querySelector('[name="ktp_' + name + '"]'); return el ? el.value : ''; }
    function domEl(name)  { return document.querySelector('[name="dom_' + name + '"]'); }
    function ktpLabel(role) {
        const sel = document.getElementById('ktp_' + role);
        if (!sel) return '';
        const o = sel.options[sel.selectedIndex];
        return (o && o.value) ? o.textContent : '';
    }
    function clearHidden() { hiddenInputs.forEach(i => i.remove()); hiddenInputs = []; }
    function applyPreview(form) {
        clearHidden();
        ROLES.concat(TEXTS).forEach(function (f) {
            const el = domEl(f);
            if (el) el.disabled = true;            // field domisili tidak ikut submit
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = 'dom_' + f; h.value = ktpVal(f);
            hiddenInputs.push(h); form.appendChild(h);  // kirim nilai KTP sebagai domisili
        });
        const line  = ROLES.map(ktpLabel).filter(Boolean).join(' — ');
        const extra = [ktpVal('kodepos'), ktpVal('jalan')].filter(Boolean).join(' · ');
        preview.querySelector('.dom-preview-text').textContent = (line || '—') + (extra ? ('  ·  ' + extra) : '');
    }
    function showPreview() {
        if (domBlok) domBlok.classList.add('hidden');
        if (preview) preview.classList.remove('hidden');
        applyPreview(cb.closest('form'));
    }
    function showEditable() {
        clearHidden();
        ROLES.concat(TEXTS).forEach(function (f) { const el = domEl(f); if (el) el.disabled = false; });
        if (domBlok) domBlok.classList.remove('hidden');
        if (preview) preview.classList.add('hidden');
    }

    if (cb) {
        cb.addEventListener('change', function () { cb.checked ? showPreview() : showEditable(); });
        document.querySelectorAll('.alamat-blok[data-prefix="ktp"] select, [name="ktp_jalan"], [name="ktp_kodepos"]')
            .forEach(el => el.addEventListener('change', function () { if (cb.checked) applyPreview(cb.closest('form')); }));
    }

    (async function init() {
        await chainInit('ktp');
        const sama = cb && ktpVal('provinsi') !== '' &&
            ROLES.every(r => ktpVal(r) === ((domEl(r) || {}).value || '')) &&
            TEXTS.every(t => ktpVal(t) === ((domEl(t) || {}).value || ''));
        if (sama) { cb.checked = true; showPreview(); }
        else { await chainInit('dom'); }
    })();
})();
</script>
<?= $this->endSection() ?>
