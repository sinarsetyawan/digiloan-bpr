<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 space-y-4">

    <!-- Tab Navigation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex border-b border-gray-100 overflow-x-auto">
            <?php
            $tabs = [
                'baru'   => ['label' => 'Masuk Baru',        'icon' => 'fa-inbox',          'color' => 'indigo'],
                'proses' => ['label' => 'Sedang Diproses',   'icon' => 'fa-spinner',        'color' => 'yellow'],
                'return' => ['label' => 'Dikembalikan ke Saya', 'icon' => 'fa-rotate-left', 'color' => 'amber'],
                'selesai'=> ['label' => 'Siap Rekomendasi',  'icon' => 'fa-circle-check',   'color' => 'teal'],
            ];
            ?>
            <?php foreach ($tabs as $key => $t): ?>
            <a href="<?= base_url('analis/antrian?tab=' . $key) ?>"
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
            <!-- Search -->
            <div class="flex items-center justify-between gap-3 mb-4">
                <p class="text-xs text-gray-500">
                    <?php if ($tab === 'baru'): ?>
                        Pengajuan yang masuk dari Sales dan belum diambil.
                    <?php elseif ($tab === 'proses'): ?>
                        Pengajuan yang sedang Anda analisa.
                    <?php elseif ($tab === 'return'): ?>
                        Pengajuan yang dikembalikan Pimpinan untuk direvisi.
                    <?php else: ?>
                        Analisa selesai, siap dikirim ke Pimpinan.
                    <?php endif; ?>
                </p>
                <form method="get" class="flex items-center gap-2">
                    <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari no. aplikasi / debitur / NIK..."
                           class="px-3 py-2 text-sm border border-gray-200 rounded-lg w-64 focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-3 py-2 text-left">#</th>
                            <th class="px-3 py-2 text-left">No. Aplikasi</th>
                            <th class="px-3 py-2 text-left">Debitur</th>
                            <th class="px-3 py-2 text-left">Sales</th>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Plafond</th>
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
                            <td class="px-3 py-2 text-gray-600 text-xs"><?= esc($r['sales_nama'] ?? '—') ?></td>
                            <td class="px-3 py-2 text-gray-700 text-xs"><?= esc($r['produk_nama']) ?></td>
                            <td class="px-3 py-2 text-right font-mono text-xs">Rp <?= number_format((int) $r['plafond_diajukan'], 0, ',', '.') ?></td>
                            <td class="px-3 py-2 text-gray-500 text-xs"><?= esc($r['submitted_at'] ? date('d/m/Y', strtotime($r['submitted_at'])) : '—') ?></td>
                            <td class="px-3 py-2">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= status_badge_class($r['status']) ?>">
                                    <?= esc($r['status']) ?>
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right space-x-1">
                                <a href="<?= base_url('analis/antrian/view/' . hid_encode((int)$r['id'])) ?>"
                                   class="inline-block px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <?php if ($tab === 'baru' || $tab === 'return'): ?>
                                <form action="<?= base_url('analis/antrian/ambil/' . hid_encode((int)$r['id'])) ?>" method="post" class="inline"
                                      onsubmit="return confirm('Ambil pengajuan ini untuk dianalisa?')">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            class="px-2 py-1 text-xs bg-primary-600 text-white rounded hover:bg-primary-700" title="Ambil">
                                        <i class="fa-solid fa-hand-pointer"></i> Ambil
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="9" class="px-3 py-10 text-center text-gray-400 italic">
                                <?php if ($tab === 'baru'): ?>
                                    Tidak ada pengajuan baru yang masuk.
                                <?php elseif ($tab === 'proses'): ?>
                                    Anda belum mengambil pengajuan apapun.
                                <?php elseif ($tab === 'return'): ?>
                                    Tidak ada pengajuan yang dikembalikan ke Anda.
                                <?php else: ?>
                                    Belum ada analisa yang siap dikirim.
                                <?php endif; ?>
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
