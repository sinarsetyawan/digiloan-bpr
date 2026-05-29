<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 space-y-4">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Daftar Produk Kredit</h2>
                <p class="text-xs text-gray-500">Total: <?= $pager->getTotal() ?? count($rows) ?></p>
            </div>
            <a href="<?= base_url('admin/master/produk-kredit/create') ?>" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-1">
                <i class="fa-solid fa-plus"></i> Tambah
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Kode</th>
                        <th class="px-3 py-2 text-left">Nama</th>
                        <th class="px-3 py-2 text-right">Bunga/Tahun</th>
                        <th class="px-3 py-2 text-right">Tenor Max</th>
                        <th class="px-3 py-2 text-right">Plafond Max</th>
                        <th class="px-3 py-2 text-center">Status</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $no = ($pager->getCurrentPage() - 1) * 15 + 1; ?>
                    <?php foreach ($rows as $r): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 text-gray-500"><?= $no++ ?></td>
                        <td class="px-3 py-2 font-mono font-semibold text-gray-800"><?= esc($r['kode']) ?></td>
                        <td class="px-3 py-2 text-gray-700"><?= esc($r['nama']) ?></td>
                        <td class="px-3 py-2 text-right text-gray-700"><?= number_format((float) $r['bunga_default_tahun'], 2, ',', '.') ?>%</td>
                        <td class="px-3 py-2 text-right text-gray-700"><?= (int) $r['tenor_max_bulan'] ?> bln</td>
                        <td class="px-3 py-2 text-right font-mono text-gray-700">Rp <?= number_format((int) $r['plafond_max'], 0, ',', '.') ?></td>
                        <td class="px-3 py-2 text-center">
                            <?php if ((int) $r['is_active'] === 1): ?>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Aktif</span>
                            <?php else: ?>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2 text-right space-x-1">
                            <a href="<?= base_url('admin/master/produk-kredit/edit/' . hid_encode((int)$r['id'])) ?>" class="inline-block px-2 py-1 text-xs bg-blue-50 text-blue-600 rounded hover:bg-blue-100"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= base_url('admin/master/produk-kredit/delete/' . hid_encode((int)$r['id'])) ?>" onclick="return confirm('Hapus produk ini?')" class="inline-block px-2 py-1 text-xs bg-red-50 text-red-600 rounded hover:bg-red-100"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-400 italic">Belum ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-end"><?= $pager->links() ?></div>
    </div>
</div>
<?= $this->endSection() ?>
