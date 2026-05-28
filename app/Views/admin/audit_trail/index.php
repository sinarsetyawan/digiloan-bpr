<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 space-y-4">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Audit Trail</h2>
                <p class="text-xs text-gray-500">Log semua perubahan data (create/update/delete). Total: <?= $pager->getTotal() ?? count($rows) ?></p>
            </div>
            <form method="get" class="flex items-center gap-2">
                <select name="user" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white">
                    <option value="">— Semua User —</option>
                    <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= ($userFilter === (int) $u['id']) ? 'selected' : '' ?>><?= esc($u['nama_lengkap']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="table" value="<?= esc($tableFilter ?? '') ?>" placeholder="Tabel..." class="px-3 py-2 text-sm border border-gray-200 rounded-lg w-40">
                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm"><i class="fa-solid fa-filter"></i></button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-3 py-2 text-left">Waktu</th>
                        <th class="px-3 py-2 text-left">User</th>
                        <th class="px-3 py-2 text-left">Aksi</th>
                        <th class="px-3 py-2 text-left">Tabel</th>
                        <th class="px-3 py-2 text-right">Record ID</th>
                        <th class="px-3 py-2 text-left">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($rows as $r): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 text-gray-600 font-mono text-xs"><?= esc($r['created_at']) ?></td>
                        <td class="px-3 py-2 text-gray-700"><?= esc($r['user_name'] ?? '—') ?></td>
                        <td class="px-3 py-2">
                            <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded-full
                                <?= match($r['action']) {
                                    'create' => 'bg-green-100 text-green-700',
                                    'update' => 'bg-blue-100 text-blue-700',
                                    'delete' => 'bg-red-100 text-red-700',
                                    'status' => 'bg-purple-100 text-purple-700',
                                    default  => 'bg-gray-100 text-gray-600',
                                } ?>">
                                <?= esc($r['action']) ?>
                            </span>
                        </td>
                        <td class="px-3 py-2 font-mono text-gray-700 text-xs"><?= esc($r['table_name']) ?></td>
                        <td class="px-3 py-2 text-right text-gray-600">#<?= esc($r['record_id']) ?></td>
                        <td class="px-3 py-2 text-gray-500 font-mono text-xs"><?= esc($r['ip_address']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                    <tr><td colspan="6" class="px-3 py-8 text-center text-gray-400 italic">Belum ada log audit.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-end"><?= $pager->links() ?></div>
    </div>
</div>
<?= $this->endSection() ?>
