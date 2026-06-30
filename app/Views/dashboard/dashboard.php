<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ══════════════════════════════════════════════════════════
     STATS CARDS
═══════════════════════════════════════════════════════════ -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    <!-- Total Nasabah -->
    <div class="card-lift bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-users text-blue-600 text-lg"></i>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2.5 py-1 rounded-full flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +8.2%
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_nasabah'] ?? 0) ?></p>
        <p class="text-sm text-gray-500 mt-0.5">Total Nasabah</p>
        <div class="mt-3 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">vs bulan lalu:
                <span class="text-green-600 font-medium">+12 nasabah</span>
            </span>
        </div>
    </div>

    <!-- Kredit Aktif -->
    <div class="card-lift bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-hand-holding-dollar text-blue-600 text-lg"></i>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2.5 py-1 rounded-full flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +5.1%
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['kredit_aktif'] ?? 0) ?></p>
        <p class="text-sm text-gray-500 mt-0.5">Kredit Aktif</p>
        <div class="mt-3 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">menunggu persetujuan:
                <span class="text-amber-600 font-medium"><?= $stats['kredit_pending'] ?? 0 ?> pengajuan</span>
            </span>
        </div>
    </div>

    <!-- Total Pinjaman -->
    <div class="card-lift bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 bg-violet-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-sack-dollar text-violet-600 text-lg"></i>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2.5 py-1 rounded-full flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +3.4%
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-900">
            Rp <?= $stats['total_pinjaman_formatted'] ?? '0' ?>
        </p>
        <p class="text-sm text-gray-500 mt-0.5">Total Pinjaman</p>
        <div class="mt-3 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">direalisasikan bulan ini:
                <span class="text-primary-600 font-medium">Rp <?= $stats['pinjaman_bulan_ini'] ?? '0' ?></span>
            </span>
        </div>
    </div>

    <!-- Tunggakan -->
    <div class="card-lift bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
            </div>
            <span class="text-xs font-semibold text-red-600 bg-red-50 px-2.5 py-1 rounded-full flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-down text-[10px]"></i> -2.0%
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_tunggakan'] ?? 0) ?></p>
        <p class="text-sm text-gray-500 mt-0.5">Kasus Tunggakan</p>
        <div class="mt-3 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">nilai tunggakan:
                <span class="text-red-600 font-medium">Rp <?= $stats['nilai_tunggakan'] ?? '0' ?></span>
            </span>
        </div>
    </div>

</div>


<!-- ══════════════════════════════════════════════════════════
     CHART + QUICK INFO
═══════════════════════════════════════════════════════════ -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    <!-- Bar Chart: Realisasi Kredit -->
    <div class="xl:col-span-2 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-gray-800">Realisasi Kredit</h3>
                <p class="text-xs text-gray-400 mt-0.5">Perbandingan 6 bulan terakhir</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="chart-period-btn text-xs font-medium px-3 py-1.5 rounded-lg bg-blue-600 text-white transition-all" data-period="6">6 Bln</button>
                <button class="chart-period-btn text-xs font-medium px-3 py-1.5 rounded-lg text-gray-500 hover:bg-gray-100 transition-all" data-period="12">12 Bln</button>
            </div>
        </div>
        <div class="relative h-60">
            <canvas id="chartKredit"></canvas>
        </div>
        <div class="flex items-center gap-5 mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                <span class="text-xs text-gray-500">Realisasi</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-blue-200"></span>
                <span class="text-xs text-gray-500">Target</span>
            </div>
        </div>
    </div>

    <!-- Donut Chart: Komposisi Kredit -->
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="mb-5">
            <h3 class="text-base font-bold text-gray-800">Komposisi Kredit</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan jenis kredit</p>
        </div>
        <div class="relative h-44 flex items-center justify-center">
            <canvas id="chartKomposisi"></canvas>
        </div>
        <div class="space-y-2 mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <span class="text-xs text-gray-600">Kredit Usaha</span>
                </div>
                <span class="text-xs font-semibold text-gray-800">42%</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                    <span class="text-xs text-gray-600">Kredit Konsumtif</span>
                </div>
                <span class="text-xs font-semibold text-gray-800">35%</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                    <span class="text-xs text-gray-600">Kredit Investasi</span>
                </div>
                <span class="text-xs font-semibold text-gray-800">23%</span>
            </div>
        </div>
    </div>

</div>


<!-- ══════════════════════════════════════════════════════════
     PROSPEK PENGAJUAN (per cabang)
═══════════════════════════════════════════════════════════ -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    <!-- Ringkasan angka -->
    <div class="xl:col-span-2 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-gray-800">Prospek Pengajuan</h3>
                <p class="text-xs text-gray-400 mt-0.5">Jumlah &amp; persentase — <?= esc($prospekScope ?? '') ?></p>
            </div>
            <span class="text-xs font-semibold text-gray-500 bg-gray-50 px-2.5 py-1 rounded-full">
                Total <?= number_format($prospekStats['total'] ?? 0) ?>
            </span>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
                <p class="text-2xl font-bold text-amber-700"><?= number_format($prospekStats['prospek'] ?? 0) ?></p>
                <p class="text-xs text-amber-700/80 mt-0.5">Prospek / Proses</p>
                <p class="text-[11px] text-amber-600 mt-1"><?= $prospekStats['pct']['prospek'] ?? 0 ?>%</p>
            </div>
            <div class="rounded-xl border border-green-100 bg-green-50 p-4">
                <p class="text-2xl font-bold text-green-700"><?= number_format($prospekStats['approve'] ?? 0) ?></p>
                <p class="text-xs text-green-700/80 mt-0.5">Approve</p>
                <p class="text-[11px] text-green-600 mt-1"><?= $prospekStats['pct']['approve'] ?? 0 ?>%</p>
            </div>
            <div class="rounded-xl border border-red-100 bg-red-50 p-4">
                <p class="text-2xl font-bold text-red-700"><?= number_format($prospekStats['ditolak'] ?? 0) ?></p>
                <p class="text-xs text-red-700/80 mt-0.5">Ditolak</p>
                <p class="text-[11px] text-red-600 mt-1"><?= $prospekStats['pct']['ditolak'] ?? 0 ?>%</p>
            </div>
        </div>
    </div>

    <!-- Donut prospek -->
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="mb-5">
            <h3 class="text-base font-bold text-gray-800">Komposisi Prospek</h3>
            <p class="text-xs text-gray-400 mt-0.5">Prospek vs Approve vs Ditolak</p>
        </div>
        <div class="relative h-44 flex items-center justify-center">
            <canvas id="chartProspek"></canvas>
        </div>
    </div>

</div>


<!-- ══════════════════════════════════════════════════════════
     RECENT TRANSACTIONS + QUICK ACTIONS
═══════════════════════════════════════════════════════════ -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

    <!-- Recent Transactions Table -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Transaksi Terbaru</h3>
                <p class="text-xs text-gray-400 mt-0.5">10 transaksi terakhir</p>
            </div>
            <a href="<?= base_url('pembayaran') ?>"
               class="text-xs font-medium text-primary-600 hover:text-primary-800 flex items-center gap-1 transition-colors">
                Lihat semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nasabah</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (!empty($transaksi)): ?>
                        <?php foreach ($transaksi as $t): ?>
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <span class="text-blue-700 font-bold text-xs">
                                            <?= strtoupper(substr($t['nama'] ?? 'N', 0, 1)) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-[13px]"><?= esc($t['nama'] ?? '-') ?></p>
                                        <p class="text-[11px] text-gray-400"><?= esc($t['no_rekening'] ?? '') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-600"><?= esc($t['jenis'] ?? '-') ?></td>
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-800">
                                Rp <?= number_format($t['jumlah'] ?? 0, 0, ',', '.') ?>
                            </td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-500"><?= $t['tanggal'] ?? '-' ?></td>
                            <td class="px-5 py-3.5">
                                <?php
                                    $status = $t['status'] ?? '';
                                    $badge  = match ($status) {
                                        'Lunas'   => 'bg-green-100 text-green-700',
                                        'Pending' => 'bg-amber-100 text-amber-700',
                                        'Cicilan' => 'bg-blue-100 text-blue-700',
                                        default   => 'bg-gray-100 text-gray-600',
                                    };
                                ?>
                                <span class="<?= $badge ?> text-[11px] font-semibold px-2.5 py-1 rounded-full">
                                    <?= esc($status) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Demo rows shown when no data -->
                        <?php
                        $demo = [
                            ['Budi Santoso',    '001-2024-001', 'Angsuran', 1500000,  'Jan 10, 2025', 'Lunas'],
                            ['Siti Rahayu',     '001-2024-002', 'Angsuran', 2000000,  'Jan 10, 2025', 'Lunas'],
                            ['Ahmad Fauzi',     '001-2024-003', 'Pencairan','50000000','Jan 09, 2025', 'Cicilan'],
                            ['Dewi Lestari',    '001-2024-004', 'Angsuran', 750000,   'Jan 09, 2025', 'Pending'],
                            ['Eko Prasetyo',    '001-2024-005', 'Angsuran', 3000000,  'Jan 08, 2025', 'Lunas'],
                        ];
                        foreach ($demo as $row):
                            $badge = match ($row[5]) {
                                'Lunas'   => 'bg-green-100 text-green-700',
                                'Pending' => 'bg-amber-100 text-amber-700',
                                'Cicilan' => 'bg-blue-100 text-blue-700',
                                default   => 'bg-gray-100 text-gray-600',
                            };
                        ?>
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <span class="text-blue-700 font-bold text-xs"><?= strtoupper(substr($row[0], 0, 1)) ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 text-[13px]"><?= $row[0] ?></p>
                                        <p class="text-[11px] text-gray-400"><?= $row[1] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-600"><?= $row[2] ?></td>
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-800">Rp <?= number_format($row[3], 0, ',', '.') ?></td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-500"><?= $row[4] ?></td>
                            <td class="px-5 py-3.5">
                                <span class="<?= $badge ?> text-[11px] font-semibold px-2.5 py-1 rounded-full"><?= $row[5] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column -->
    <div class="flex flex-col gap-4">

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="<?= base_url('nasabah/create') ?>"
                   class="flex flex-col items-center gap-2 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-100 transition-all group">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm shadow-blue-300/50">
                        <i class="fa-solid fa-user-plus text-white text-sm"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-blue-700 text-center leading-tight">Nasabah Baru</span>
                </a>
                <a href="<?= base_url('kredit/pengajuan') ?>"
                   class="flex flex-col items-center gap-2 p-3 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-100 transition-all group">
                    <div class="w-10 h-10 bg-sky-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm shadow-sky-300/50">
                        <i class="fa-solid fa-file-signature text-white text-sm"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-sky-700 text-center leading-tight">Ajukan Kredit</span>
                </a>
                <a href="<?= base_url('pembayaran/input') ?>"
                   class="flex flex-col items-center gap-2 p-3 rounded-xl bg-green-50 hover:bg-green-100 border border-green-100 transition-all group">
                    <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm shadow-green-300/50">
                        <i class="fa-solid fa-money-bill-wave text-white text-sm"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-green-700 text-center leading-tight">Input Bayar</span>
                </a>
                <a href="<?= base_url('laporan/kredit') ?>"
                   class="flex flex-col items-center gap-2 p-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 transition-all group">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm shadow-indigo-300/50">
                        <i class="fa-solid fa-chart-line text-white text-sm"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-indigo-700 text-center leading-tight">Laporan</span>
                </a>
            </div>
        </div>

        <!-- Upcoming Due -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex-1">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-800">Jatuh Tempo Hari Ini</h3>
                <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-0.5 rounded-full">
                    <?= $jatuh_tempo_count ?? 5 ?> nasabah
                </span>
            </div>
            <div class="space-y-3">
                <?php
                $jt_demo = [
                    ['Budi S.',   'KR-001', 'Rp 1.500.000'],
                    ['Ani W.',    'KR-024', 'Rp 850.000'],
                    ['Hendra K.', 'KR-037', 'Rp 2.200.000'],
                ];
                foreach ($jt_demo as $jt):
                ?>
                <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center">
                            <span class="text-amber-700 text-[10px] font-bold"><?= strtoupper(substr($jt[0], 0, 1)) ?></span>
                        </div>
                        <div>
                            <p class="text-[13px] font-medium text-gray-800"><?= $jt[0] ?></p>
                            <p class="text-[11px] text-gray-400"><?= $jt[1] ?></p>
                        </div>
                    </div>
                    <span class="text-[12px] font-semibold text-gray-800"><?= $jt[2] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <a href="<?= base_url('kredit/angsuran') ?>"
               class="mt-3 w-full flex items-center justify-center gap-2 py-2.5 text-xs font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all">
                <i class="fa-solid fa-calendar-check text-xs"></i> Lihat Semua Angsuran
            </a>
        </div>

    </div>

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {

    // ── Bar Chart: Realisasi Kredit ─────────────────────────────
    const ctx1 = document.getElementById('chartKredit').getContext('2d');
    const gradientBar = ctx1.createLinearGradient(0, 0, 0, 200);
    gradientBar.addColorStop(0, 'rgba(37, 99, 235, 0.9)');
    gradientBar.addColorStop(1, 'rgba(96, 165, 250, 0.45)');

    const chartKredit = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan'],
            datasets: [
                {
                    label: 'Realisasi (Rp Juta)',
                    data: [320, 480, 390, 520, 610, 740],
                    backgroundColor: gradientBar,
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Target (Rp Juta)',
                    data: [400, 450, 450, 500, 550, 700],
                    backgroundColor: 'rgba(191, 219, 254, 0.45)',
                    borderRadius: 8,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e3a8a',
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 11 },
                    padding: 10,
                    cornerRadius: 10,
                    callbacks: {
                        label: ctx => ' Rp ' + ctx.raw + ' Juta'
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#9ca3af' } },
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
                    ticks: { font: { size: 11 }, color: '#9ca3af', callback: v => 'Rp ' + v + 'jt' }
                }
            }
        }
    });

    // ── Donut Chart: Komposisi Kredit ───────────────────────────
    const ctx2 = document.getElementById('chartKomposisi').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Kredit Usaha', 'Kredit Konsumtif', 'Kredit Investasi'],
            datasets: [{
                data: [42, 35, 23],
                backgroundColor: ['#2563eb', '#38bdf8', '#6366f1'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e3a8a',
                    bodyFont: { size: 12 },
                    padding: 10,
                    cornerRadius: 10,
                    callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw + '%' }
                }
            }
        }
    });

    // ── Donut Chart: Prospek Pengajuan (per cabang) ─────────────
    const elProspek = document.getElementById('chartProspek');
    if (elProspek) {
        new Chart(elProspek.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Prospek/Proses', 'Approve', 'Ditolak'],
                datasets: [{
                    data: [
                        <?= (int) ($prospekStats['prospek'] ?? 0) ?>,
                        <?= (int) ($prospekStats['approve'] ?? 0) ?>,
                        <?= (int) ($prospekStats['ditolak'] ?? 0) ?>
                    ],
                    backgroundColor: ['#f59e0b', '#16a34a', '#dc2626'],
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e3a8a', bodyFont: { size: 12 }, padding: 10, cornerRadius: 10,
                        callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw }
                    }
                }
            }
        });
    }

    // ── Period Buttons ──────────────────────────────────────────
    const datasets6  = [[320,480,390,520,610,740],[400,450,450,500,550,700]];
    const labels6    = ['Agu','Sep','Okt','Nov','Des','Jan'];
    const datasets12 = [[210,280,310,390,320,480,390,520,610,740,680,720],[300,320,350,380,400,450,450,500,550,700,650,700]];
    const labels12   = ['Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des','Jan'];

    $('.chart-period-btn').on('click', function () {
        const period = parseInt($(this).data('period'));
        $('.chart-period-btn').removeClass('bg-blue-600 text-white').addClass('text-gray-500 hover:bg-gray-100');
        $(this).addClass('bg-blue-600 text-white').removeClass('text-gray-500 hover:bg-gray-100');

        if (period === 6) {
            chartKredit.data.labels = labels6;
            chartKredit.data.datasets[0].data = datasets6[0];
            chartKredit.data.datasets[1].data = datasets6[1];
        } else {
            chartKredit.data.labels = labels12;
            chartKredit.data.datasets[0].data = datasets12[0];
            chartKredit.data.datasets[1].data = datasets12[1];
        }
        chartKredit.update();
    });

});
</script>
<?= $this->endSection() ?>
