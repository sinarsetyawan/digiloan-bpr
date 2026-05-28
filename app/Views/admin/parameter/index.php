<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 sm:p-6 max-w-3xl mx-auto space-y-4">

    <form action="<?= base_url('admin/parameter/update') ?>" method="post" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="text-base font-semibold text-gray-800">Parameter Sistem</h2>
        <p class="text-xs text-gray-500">Threshold rasio keuangan dan SLA proses kredit.</p>

        <div class="divide-y divide-gray-100">
            <?php foreach ($params as $p): ?>
            <div class="py-3 grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                <div>
                    <p class="text-sm font-medium text-gray-800"><?= esc($p['param_key']) ?></p>
                    <p class="text-xs text-gray-500"><?= esc($p['keterangan']) ?></p>
                </div>
                <div class="md:col-span-2 flex items-center gap-2">
                    <input type="<?= $p['param_type'] === 'text' ? 'text' : 'number' ?>" step="any"
                           name="values[<?= esc($p['param_key']) ?>]"
                           value="<?= esc($p['param_value']) ?>"
                           class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    <?php if ($p['param_type'] === 'percent'): ?>
                        <span class="text-sm text-gray-500">%</span>
                    <?php elseif ($p['param_type'] === 'number'): ?>
                        <span class="text-xs text-gray-400 uppercase font-semibold tracking-wider">num</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                <i class="fa-solid fa-save mr-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
