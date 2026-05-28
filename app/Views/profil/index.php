<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto p-4 sm:p-6 space-y-6">

    <?php if (session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
            <i class="fa-solid fa-circle-check mr-1"></i> <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>
    <?php if (session('errors')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc pl-5">
                <?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Info Akun -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">Informasi Akun</h3>
        <p class="text-xs text-gray-500 mb-4">Data dasar akun Anda.</p>

        <form action="<?= base_url('profil/update') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Username</label>
                    <input type="text" value="<?= esc($user['username']) ?>" disabled class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Role</label>
                    <input type="text" value="<?= esc(ucfirst($user['role'])) ?>" disabled class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= esc(old('nama_lengkap', $user['nama_lengkap'])) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Cabang</label>
                    <input type="text" value="<?= esc($cabang['nama_cabang'] ?? '—') ?>" disabled class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Login Terakhir</label>
                    <input type="text" value="<?= esc($user['last_login'] ?? 'Belum pernah') ?>" disabled class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-600">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                    <i class="fa-solid fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>

    <!-- Ganti Password -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">Ganti Password</h3>
        <p class="text-xs text-gray-500 mb-4">Minimal 6 karakter.</p>

        <form action="<?= base_url('profil/password') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Lama</label>
                    <input type="password" name="old_password" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru</label>
                    <input type="password" name="new_password" minlength="6" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" minlength="6" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                    <i class="fa-solid fa-key mr-1"></i> Ubah Password
                </button>
            </div>
        </form>
    </div>

    <!-- Set PIN (untuk Pimpinan/Admin) -->
    <?php if (in_array($user['role'], ['pimpinan', 'admin'], true)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1">PIN Tanda Tangan Digital</h3>
        <p class="text-xs text-gray-500 mb-4">PIN 6 digit untuk approval pengajuan kredit. <?= ! empty($user['pin']) ? '<span class="text-green-600 font-semibold">(PIN sudah diset)</span>' : '<span class="text-amber-600 font-semibold">(Belum diset)</span>' ?></p>

        <form action="<?= base_url('profil/pin') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-md">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">PIN Baru (6 digit)</label>
                    <input type="password" name="new_pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm tracking-widest focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi PIN</label>
                    <input type="password" name="confirm_pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm tracking-widest focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                    <i class="fa-solid fa-shield-halved mr-1"></i> Simpan PIN
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
