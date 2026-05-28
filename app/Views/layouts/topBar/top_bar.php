<header class="sticky top-0 z-20 bg-white border-b border-gray-200 shadow-sm">
    <div class="flex items-center justify-between px-4 sm:px-5 lg:px-6 h-16 gap-3">

        <!-- LEFT: hamburger + breadcrumb -->
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">

            <!-- Mobile hamburger -->
            <button id="btn-sidebar-mobile"
                    class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-all flex-shrink-0">
                <i class="fa-solid fa-bars text-gray-500"></i>
            </button>

            <!-- Desktop collapse -->
            <button id="btn-sidebar-desktop"
                    class="hidden lg:flex w-9 h-9 items-center justify-center rounded-xl hover:bg-gray-100 transition-all flex-shrink-0">
                <i class="fa-solid fa-bars-staggered text-gray-500"></i>
            </button>

            <!-- Divider (desktop only) -->
            <div class="hidden lg:block w-px h-5 bg-gray-200 flex-shrink-0"></div>

            <!-- Breadcrumb — hidden on xs, visible sm+ -->
            <nav class="hidden sm:flex items-center gap-1.5 text-sm min-w-0">
                <a href="<?= base_url('dashboard') ?>"
                   class="text-gray-400 hover:text-primary-600 transition-colors flex-shrink-0">
                    <i class="fa-solid fa-house text-xs"></i>
                </a>
                <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <i class="fa-solid fa-chevron-right text-gray-300 text-[10px] flex-shrink-0"></i>
                        <?php if (!empty($crumb['url'])): ?>
                            <a href="<?= $crumb['url'] ?>"
                               class="text-gray-500 hover:text-primary-600 transition-colors truncate max-w-[120px] sm:max-w-none">
                                <?= esc($crumb['label']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-primary-600 font-semibold truncate max-w-[120px] sm:max-w-none">
                                <?= esc($crumb['label']) ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <i class="fa-solid fa-chevron-right text-gray-300 text-[10px] flex-shrink-0"></i>
                    <span class="text-primary-600 font-semibold truncate"><?= esc($page_title ?? 'Dashboard') ?></span>
                <?php endif; ?>
            </nav>

            <!-- Page title on mobile xs -->
            <span class="sm:hidden text-sm font-semibold text-gray-800 truncate">
                <?= esc($page_title ?? 'Dashboard') ?>
            </span>
        </div>

        <!-- RIGHT: search + notif + profile -->
        <div class="flex items-center gap-1 sm:gap-1.5 flex-shrink-0">

            <!-- Search (hidden xs, shown md+) -->
            <div class="topbar-search relative hidden md:block">
                <input id="global-search" type="text" placeholder="Cari sesuatu..."
                       class="w-44 lg:w-52 xl:w-64 pl-9 pr-4 py-2 text-sm bg-gray-50 border border-gray-200
                              rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500/20
                              focus:border-primary-400 focus:bg-white transition-all placeholder-gray-400">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2
                          text-gray-400 text-xs pointer-events-none"></i>
            </div>

            <!-- Search icon (xs only) -->
            <button class="md:hidden w-9 h-9 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-all">
                <i class="fa-solid fa-magnifying-glass text-gray-500 text-sm"></i>
            </button>

            <!-- Notification -->
            <div class="relative" id="notif-container">
                <button id="btn-notif"
                        class="relative w-9 h-9 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-all">
                    <i class="fa-solid fa-bell text-gray-500 text-sm"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-primary-500 rounded-full ring-2 ring-white"></span>
                </button>

                <div id="notif-dropdown"
                     class="dropdown-menu hidden absolute right-0 top-full mt-2
                            w-72 sm:w-80 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                        <p class="font-semibold text-sm text-gray-800">Notifikasi</p>
                        <span class="text-[11px] bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-medium">3 baru</span>
                    </div>
                    <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
                        <a href="#" class="flex gap-3 px-4 py-3 hover:bg-gray-50 transition-all">
                            <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-file-signature text-blue-500 text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-800">Pengajuan Kredit Baru</p>
                                <p class="text-xs text-gray-500 truncate">Nasabah A mengajukan kredit Rp 50 juta</p>
                                <p class="text-[11px] text-primary-500 mt-0.5">5 menit lalu</p>
                            </div>
                        </a>
                        <a href="#" class="flex gap-3 px-4 py-3 hover:bg-gray-50 transition-all">
                            <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-800">Jatuh Tempo Angsuran</p>
                                <p class="text-xs text-gray-500 truncate">5 nasabah memiliki angsuran jatuh tempo</p>
                                <p class="text-[11px] text-primary-500 mt-0.5">1 jam lalu</p>
                            </div>
                        </a>
                        <a href="#" class="flex gap-3 px-4 py-3 hover:bg-gray-50 transition-all">
                            <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-circle-check text-green-500 text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-800">Pembayaran Diterima</p>
                                <p class="text-xs text-gray-500 truncate">Nasabah B melakukan pembayaran angsuran</p>
                                <p class="text-[11px] text-primary-500 mt-0.5">2 jam lalu</p>
                            </div>
                        </a>
                    </div>
                    <div class="px-4 py-2.5 border-t border-gray-100 text-center">
                        <a href="#" class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                            Lihat semua notifikasi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="w-px h-5 bg-gray-200 hidden sm:block"></div>

            <!-- Profile -->
            <div class="relative" id="profile-container">
                <button id="btn-profile"
                        class="flex items-center gap-2 px-2 sm:px-2.5 py-1.5 rounded-xl hover:bg-gray-100 transition-all">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700
                                rounded-xl flex items-center justify-center shadow shadow-blue-300/40 flex-shrink-0">
                        <i class="fa-solid fa-user text-white text-xs"></i>
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-[13px] font-semibold text-gray-800 leading-tight">
                            <?= esc(session('nama_lengkap') ?? session('username') ?? 'Admin') ?>
                        </p>
                        <p class="text-[11px] text-gray-400 leading-tight capitalize">
                            <?= esc(session('role') ?? 'Admin') ?>
                        </p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-gray-400 text-[10px] hidden md:block"></i>
                </button>

                <div id="profile-dropdown"
                     class="dropdown-menu hidden absolute right-0 top-full mt-2
                            w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-sm font-bold text-gray-800">
                            <?= esc(session('nama_lengkap') ?? session('username') ?? 'Admin') ?>
                        </p>
                        <p class="text-xs text-gray-400 truncate"><?= esc(session('email') ?? '-') ?></p>
                    </div>
                    <a href="<?= base_url('profil') ?>"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-600
                              hover:bg-gray-50 hover:text-gray-900 transition-all">
                        <i class="fa-regular fa-circle-user text-gray-400 w-4"></i> Profil Saya
                    </a>
                    <div class="border-t border-gray-100 mt-1 pt-1">
                        <a href="<?= base_url('logout') ?>"
                           class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-500
                                  hover:bg-red-50 hover:text-red-700 transition-all">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
