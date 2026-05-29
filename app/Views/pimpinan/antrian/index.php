<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 space-y-4">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Tab Navigation -->
        <div class="flex border-b border-gray-100 overflow-x-auto">
            <?php
            $tabs = [
                'pending'  => ['label' => 'Menunggu Keputusan', 'icon' => 'fa-clock',         'color' => 'purple'],
                'approved' => ['label' => 'Disetujui',          'icon' => 'fa-circle-check',  'color' => 'green'],
                'rejected' => ['label' => 'Ditolak',            'icon' => 'fa-circle-xmark',  'color' => 'red'],
                'returned' => ['label' => 'Dikembalikan',       'icon' => 'fa-rotate-left',   'color' => 'amber'],
            ];
            ?>
            <?php foreach ($tabs as $key => $t): ?>
            <a href="<?= base_url('pimpinan/antrian?tab=' . $key) ?>"
               class="flex items-center gap-2 px-4 py-3.5 text-sm font-medium whitespace-nowrap border-b-2 transition-all
                      <?= $tab === $key
                          ? 'border-primary-600 text-primary-700 bg-primary-50/40'
                          : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' ?>">
                <i class="fa-solid <?= $t['icon'] ?> text-xs"></i>
                <?= $t['label'] ?>
                <?php if ($counts[$key] > 0): ?>
                <span class="ml-1 text-[10px] font-bold px-1.5 py-0.5 rounded-full
                      <?= $tab === $key ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-600' ?>">
                    <?= $counts[$key] ?>
                </span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="p-5">
            <div class="flex items-center justify-between gap-3 mb-4">
                <p class="text-xs text-gray-500">
                    <?php if ($tab === 'pending'): ?>
                        Pengajuan dari Analis yang menunggu keputusan Anda.
                    <?php elseif ($tab === 'approved'): ?>
                        Pengajuan yang sudah Anda setujui.
                    <?php elseif ($tab === 'rejected'): ?>
                        Pengajuan yang sudah Anda tolak.
                    <?php else: ?>
                        Pengajuan yang Anda kembalikan ke Analis.
                    <?php endif; ?>
                </p>
                <form method="get" class="flex items-center gap-2">
                    <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari no. aplikasi / debitur..."
                           class="px-3 py-2 text-sm border border-gray-200 rounded-lg w-64 focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-3 py-2 text-left">#</th>
                            <th class="px-3 py-2 text-left">No. Aplikasi</th>
                            <th class="px-3 py-2 text-left">Debitur</th>
                            <th class="px-3 py-2 text-left">Analis</th>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Plafond Rekom.</th>
                            <th class="px-3 py-2 text-left">Submit</th>
                            <th class="px-3 py-2 text-left">Status</th>
                            <th class="px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $no = ($pager->getCurrentPage() - 1) * 15 + 1; ?>
                        <?php foreach ($rows as $r): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-gray-500"><?= $no++ ?></td>
                            <td class="px-3 py-2 font-mono text-xs text-gray-700"><?= esc($r['no_aplikasi'] ?? '—') ?></td>
                            <td class="px-3 py-2">
                                <div class="font-medium text-gray-800"><?= esc($r['debitur_nama']) ?></div>
                                <div class="text-xs text-gray-500 font-mono"><?= esc($r['nik']) ?></div>
                            </td>
                            <td class="px-3 py-2 text-gray-600 text-xs"><?= esc($r['analis_nama'] ?? '—') ?></td>
                            <td class="px-3 py-2 text-gray-700 text-xs"><?= esc($r['produk_nama']) ?></td>
                            <td class="px-3 py-2 text-right font-mono text-xs">Rp <?= number_format((int) ($r['plafond_direkomendasikan'] ?? 0), 0, ',', '.') ?></td>
                            <td class="px-3 py-2 text-gray-500 text-xs"><?= esc($r['mak_submitted'] ? date('d/m/Y', strtotime($r['mak_submitted'])) : '—') ?></td>
                            <td class="px-3 py-2">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= status_badge_class($r['status']) ?>">
                                    <?= esc($r['status']) ?>
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right">
                                <a href="<?= base_url('pimpinan/antrian/view/' . hid_encode((int)$r['id'])) ?>"
                                   class="inline-block px-3 py-1.5 text-xs bg-primary-600 text-white rounded hover:bg-primary-700">
                                    <i class="fa-solid fa-eye mr-1"></i> Review
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="9" class="px-3 py-10 text-center text-gray-400 italic">
                                Tidak ada pengajuan di kategori ini.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end"><?= $pager->links() ?></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
