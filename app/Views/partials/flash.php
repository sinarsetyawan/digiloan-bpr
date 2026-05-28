<?php if (session('success')): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-4">
    <i class="fa-solid fa-circle-check mr-1"></i> <?= esc(session('success')) ?>
</div>
<?php endif; ?>
<?php if (session('error')): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?= esc(session('error')) ?>
</div>
<?php endif; ?>
<?php if (session('errors')): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
    <ul class="list-disc pl-5">
        <?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
