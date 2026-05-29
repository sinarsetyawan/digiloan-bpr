<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-5xl mx-auto space-y-4">

    <div class="flex items-center justify-between">
        <a href="<?= base_url('sales/pipeline') ?>" class="text-sm text-gray-500 hover:text-primary-600"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali</a>
        <div class="flex gap-2">
            <a href="<?= base_url('sales/prospek/create/' . hid_encode((int)$debitur['id'])) ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg"><i class="fa-solid fa-file-circle-plus mr-1"></i> Buat Pengajuan</a>
            <a href="<?= base_url('sales/pipeline/edit/' . hid_encode((int)$debitur['id'])) ?>" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2 rounded-lg"><i class="fa-solid fa-pen mr-1"></i> Edit</a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Data Identitas</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-sm">
            <div><span class="text-xs text-gray-500 block">NIK</span><span class="font-mono"><?= esc($debitur['nik']) ?></span></div>
            <div><span class="text-xs text-gray-500 block">No. KK</span><span class="font-mono"><?= esc($debitur['no_kk'] ?? '—') ?></span></div>
            <div><span class="text-xs text-gray-500 block">Nama Lengkap</span><span class="font-medium"><?= esc($debitur['nama_lengkap']) ?></span></div>
            <div class="md:col-span-3"><span class="text-xs text-gray-500 block">Alamat</span><?= esc($debitur['alamat']) ?></div>
            <div><span class="text-xs text-gray-500 block">No. HP</span><?= esc($debitur['no_hp']) ?></div>
            <div><span class="text-xs text-gray-500 block">No. Telepon</span><?= esc($debitur['no_telp'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Jenis Kelamin</span><?= $debitur['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></div>
            <div><span class="text-xs text-gray-500 block">Tempat / Tgl Lahir</span><?= esc($debitur['tempat_lahir']) ?>, <?= esc($debitur['tanggal_lahir']) ?></div>
            <div><span class="text-xs text-gray-500 block">Status Perkawinan</span><?= esc($debitur['status_perkawinan']) ?></div>
            <div><span class="text-xs text-gray-500 block">Pendidikan</span><?= esc($debitur['pendidikan'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Nama Ibu</span><?= esc($debitur['nama_ibu'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Tempat Tinggal</span><?= esc($debitur['status_tempat_tinggal'] ?? '—') ?></div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Data Usaha</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div><span class="text-xs text-gray-500 block">Jenis Usaha</span><?= esc($jenisUsaha['nama'] ?? $debitur['jenis_usaha_text'] ?? '—') ?></div>            
            <div><span class="text-xs text-gray-500 block">Deskripsi Usaha</span><?= esc($debitur['jenis_usaha_text'] ?? '—') ?></div>
            <div><span class="text-xs text-gray-500 block">Alamat Usaha</span><?= esc($debitur['alamat_usaha'] ?? '—') ?></div>
        </div>
    </div>

    <?php if (! empty($debitur['pasangan'])): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Data Pasangan</h2>
        <div class="space-y-3">
        <?php foreach ($debitur['pasangan'] as $p): ?>
            <div class="border border-gray-100 rounded-lg p-3 grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                <div><span class="text-xs text-gray-500 block">Nama</span><?= esc($p['nama']) ?></div>
                <div><span class="text-xs text-gray-500 block">NIK</span><span class="font-mono"><?= esc($p['nik_pasangan'] ?? '—') ?></span></div>
                <div><span class="text-xs text-gray-500 block">No. HP</span><?= esc($p['no_hp'] ?? '—') ?></div>
                <div><span class="text-xs text-gray-500 block">Tempat/Tgl Lahir</span><?= esc(($p['tempat_lahir'] ?? '—') . ', ' . ($p['tanggal_lahir'] ?? '')) ?></div>
                <div class="md:col-span-2"><span class="text-xs text-gray-500 block">Alamat</span><?= esc($p['alamat'] ?? '—') ?></div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Riwayat Pengajuan Kredit</h2>
        <?php if (empty($pengajuan)): ?>
            <p class="text-sm text-gray-400 italic">Belum ada pengajuan kredit.</p>
        <?php else: ?>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                <tr>
                    <th class="px-3 py-2 text-left">No. Aplikasi</th>
                    <th class="px-3 py-2 text-right">Plafond</th>
                    <th class="px-3 py-2 text-right">Tenor</th>
                    <th class="px-3 py-2 text-left">Status</th>
                    <th class="px-3 py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($pengajuan as $p): ?>
                <tr>
                    <td class="px-3 py-2 font-mono text-xs"><?= esc($p['no_aplikasi'] ?? '— belum dikirim —') ?></td>
                    <td class="px-3 py-2 text-right">Rp <?= number_format((int) $p['plafond_diajukan'], 0, ',', '.') ?></td>
                    <td class="px-3 py-2 text-right"><?= (int) $p['tenor_bulan'] ?> bln</td>
                    <td class="px-3 py-2"><span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= status_badge_class($p['status']) ?>"><?= esc($p['status']) ?></span></td>
                    <td class="px-3 py-2 text-right">
                        <a href="<?= base_url('sales/prospek/view/' . hid_encode((int)$p['id'])) ?>" class="text-xs text-primary-600 hover:underline">Lihat</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
