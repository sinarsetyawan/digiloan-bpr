<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-3xl mx-auto">

    <form action="<?= $row ? base_url('admin/master/produk-kredit/update/' . hid_encode((int)$row['id'])) : base_url('admin/master/produk-kredit/store') ?>" method="post" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="text-base font-semibold text-gray-800"><?= $row ? 'Edit Produk Kredit' : 'Tambah Produk Kredit' ?></h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kode <span class="text-red-500">*</span></label>
                <input type="text" name="kode" value="<?= esc(old('kode', $row['kode'] ?? '')) ?>" maxlength="20" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm uppercase focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Bunga Default per Tahun (%) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="bunga_default_tahun" value="<?= esc(old('bunga_default_tahun', $row['bunga_default_tahun'] ?? '0')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tenor Maksimum (bulan) <span class="text-red-500">*</span></label>
                <input type="number" name="tenor_max_bulan" value="<?= esc(old('tenor_max_bulan', $row['tenor_max_bulan'] ?? '12')) ?>" min="1" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Plafond Maksimum (Rp) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none">Rp</span>
                    <input type="text" inputmode="numeric" data-ribuan data-target="#plafond_max"
                           value="<?= esc(old('plafond_max', $row['plafond_max'] ?? '')) ?>"
                           placeholder="0" class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    <input type="hidden" name="plafond_max" id="plafond_max" value="<?= esc(old('plafond_max', $row['plafond_max'] ?? '')) ?>">
                </div>
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" <?= ((int) old('is_active', $row['is_active'] ?? 1) === 1) ? 'checked' : '' ?> class="rounded"> Aktif
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="<?= base_url('admin/master/produk-kredit') ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg"><i class="fa-solid fa-save mr-1"></i> Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
