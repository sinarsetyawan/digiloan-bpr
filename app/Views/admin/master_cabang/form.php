<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

    <form action="<?= $row ? base_url('admin/master/cabang/update/' . hid_encode((int)$row['id'])) : base_url('admin/master/cabang/store') ?>" method="post" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="text-base font-semibold text-gray-800"><?= $row ? 'Edit Cabang' : 'Tambah Cabang' ?></h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Cabang <span class="text-red-500">*</span></label>
                <input type="text" name="kode_cabang" value="<?= esc(old('kode_cabang', $row['kode_cabang'] ?? '')) ?>" maxlength="10" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm uppercase focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Cabang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_cabang" value="<?= esc(old('nama_cabang', $row['nama_cabang'] ?? '')) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500"><?= esc(old('alamat', $row['alamat'] ?? '')) ?></textarea>
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" <?= ((int) old('is_active', $row['is_active'] ?? 1) === 1) ? 'checked' : '' ?> class="rounded">
                    Aktif
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="<?= base_url('admin/master/cabang') ?>" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                <i class="fa-solid fa-save mr-1"></i> Simpan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
