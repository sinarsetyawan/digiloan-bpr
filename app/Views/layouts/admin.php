<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> — <?= APP_NAME ?></title>

    <!-- ① Inter Font — lokal (300–700) -->
    <link rel="stylesheet" href="<?= base_url('assets/custom/fonts/inter/inter.css') ?>">

    <!-- ② Font Awesome 6.5.1 — lokal -->
    <link rel="stylesheet" href="<?= base_url('assets/fontawesome/css/all.min.css') ?>">

    <!-- ③ Admin CSS — lokal -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin.css') ?>">

    <!-- ④ Tailwind CSS play-CDN — lokal -->
    <script src="<?= base_url('assets/tailwind/tailwind.min.js') ?>"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>

    <!-- ⑤ jQuery 3.7.1 — lokal -->
    <script src="<?= base_url('assets/jquery/jquery.min.js') ?>"></script>

    <!-- ⑥ Chart.js 4.4.0 — lokal -->
    <script src="<?= base_url('assets/chartjs/chart.umd.min.js') ?>"></script>
</head>
<body class="bg-slate-50 text-gray-800 antialiased">

<!-- ══════════════════════════════════════════════════════════
     MOBILE OVERLAY
═══════════════════════════════════════════════════════════ -->
<div id="overlay"
     class="fixed inset-0 bg-black/40 backdrop-blur-[2px] z-30 hidden lg:hidden"></div>

<!-- ══════════════════════════════════════════════════════════
     SIDEBAR  (white)
═══════════════════════════════════════════════════════════ -->
<aside id="sidebar"
       class="fixed top-0 left-0 h-full w-64 z-40 flex flex-col overflow-y-auto
              bg-white border-r border-gray-200 shadow-sm
              -translate-x-full lg:translate-x-0">

    <!-- ── Brand ── -->
    <div class="brand-wrap flex items-center gap-3 px-5 py-[18px] border-b border-gray-100 flex-shrink-0">
        <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md shadow-blue-300/40">
            <i class="fa-solid fa-landmark text-white text-base"></i>
        </div>
        <div class="brand-name min-w-0">
            <h1 class="text-gray-900 font-bold text-[13px] leading-tight truncate"><?= APP_NAME ?></h1>
            <span class="text-primary-500 text-[10px] font-semibold tracking-wider uppercase">Admin Panel</span>
        </div>
    </div>

    <!-- ── Navigation ── -->
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

        <!-- ─ Section: Menu Utama ─ -->
        <p class="sidebar-label text-gray-400 text-[10px] font-bold uppercase tracking-widest px-3 pt-1 pb-2">
            Menu Utama
        </p>

        <!-- Dashboard -->
        <a href="<?= base_url('dashboard') ?>"
           data-href="<?= base_url('dashboard') ?>"
           class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                  hover:bg-blue-50 hover:text-blue-600 transition-all group">
            <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                         bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                <i class="fa-solid fa-gauge-high text-sm"></i>
            </span>
            <span class="sidebar-text text-sm font-medium">Dashboard</span>
        </a>

        <!-- Nasabah -->
        <div class="nav-item" data-submenu="nasabah">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-users text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Nasabah</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-nasabah">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('nasabah') ?>"
                       data-href="<?= base_url('nasabah') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Daftar Nasabah
                    </a>
                    <a href="<?= base_url('nasabah/create') ?>"
                       data-href="<?= base_url('nasabah/create') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Tambah Nasabah
                    </a>
                </div>
            </div>
        </div>

        <!-- Kredit -->
        <div class="nav-item" data-submenu="kredit">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-hand-holding-dollar text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Kredit</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-kredit">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('kredit/pengajuan') ?>"
                       data-href="<?= base_url('kredit/pengajuan') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Pengajuan Kredit
                    </a>
                    <a href="<?= base_url('kredit') ?>"
                       data-href="<?= base_url('kredit') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Daftar Kredit
                    </a>
                    <a href="<?= base_url('kredit/angsuran') ?>"
                       data-href="<?= base_url('kredit/angsuran') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Angsuran
                    </a>
                </div>
            </div>
        </div>

        <!-- Pembayaran -->
        <div class="nav-item" data-submenu="pembayaran">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-money-bill-transfer text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Pembayaran</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-pembayaran">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('pembayaran/input') ?>"
                       data-href="<?= base_url('pembayaran/input') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Input Pembayaran
                    </a>
                    <a href="<?= base_url('pembayaran') ?>"
                       data-href="<?= base_url('pembayaran') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Riwayat Pembayaran
                    </a>
                </div>
            </div>
        </div>

        <!-- ─ Section: Laporan ─ -->
        <p class="sidebar-label text-gray-400 text-[10px] font-bold uppercase tracking-widest px-3 pt-4 pb-2">
            Laporan
        </p>

        <!-- Laporan -->
        <div class="nav-item" data-submenu="laporan">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-chart-pie text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Laporan</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-laporan">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('laporan/kredit') ?>"
                       data-href="<?= base_url('laporan/kredit') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Laporan Kredit
                    </a>
                    <a href="<?= base_url('laporan/pembayaran') ?>"
                       data-href="<?= base_url('laporan/pembayaran') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Laporan Pembayaran
                    </a>
                    <a href="<?= base_url('laporan/tunggakan') ?>"
                       data-href="<?= base_url('laporan/tunggakan') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Tunggakan
                    </a>
                </div>
            </div>
        </div>

        <!-- ─ Section: Pengaturan ─ -->
        <p class="sidebar-label text-gray-400 text-[10px] font-bold uppercase tracking-widest px-3 pt-4 pb-2">
            Pengaturan
        </p>

        <!-- Master Data -->
        <div class="nav-item" data-submenu="master">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-database text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Master Data</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-master">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('master/jenis-kredit') ?>"
                       data-href="<?= base_url('master/jenis-kredit') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Jenis Kredit
                    </a>
                    <a href="<?= base_url('master/suku-bunga') ?>"
                       data-href="<?= base_url('master/suku-bunga') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Suku Bunga
                    </a>
                </div>
            </div>
        </div>

        <!-- Manajemen User -->
        <div class="nav-item" data-submenu="users">
            <a href="#" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-500
                               hover:bg-blue-50 hover:text-blue-600 transition-all group cursor-pointer">
                <span class="nav-icon w-8 h-8 flex items-center justify-center rounded-lg
                             bg-gray-100 group-hover:bg-blue-100 flex-shrink-0 transition-all">
                    <i class="fa-solid fa-user-shield text-sm"></i>
                </span>
                <span class="sidebar-text text-sm font-medium flex-1">Manajemen User</span>
                <i class="fa-solid fa-chevron-right submenu-arrow text-[10px] text-gray-400 transition-transform duration-200"></i>
            </a>
            <div class="submenu" id="submenu-users">
                <div class="pl-11 pb-1 pt-0.5 space-y-0.5">
                    <a href="<?= base_url('users') ?>"
                       data-href="<?= base_url('users') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Daftar User
                    </a>
                    <a href="<?= base_url('users/create') ?>"
                       data-href="<?= base_url('users/create') ?>"
                       class="submenu-link flex items-center gap-2 px-3 py-2 text-[13px] text-gray-500
                              hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                        <i class="sub-dot fa-solid fa-circle text-[5px] text-gray-300"></i> Tambah User
                    </a>
                </div>
            </div>
        </div>

    </nav>

    <!-- ── User Profile at bottom ── -->
    <div class="flex-shrink-0 border-t border-gray-100 px-4 py-3.5">
        <div class="user-wrap flex items-center gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl
                        flex items-center justify-center flex-shrink-0 shadow shadow-blue-300/40">
                <i class="fa-solid fa-user text-white text-sm"></i>
            </div>
            <div class="user-info flex-1 min-w-0">
                <p class="text-gray-800 text-[13px] font-semibold truncate">
                    <?= esc(session('nama_lengkap') ?? session('username') ?? 'Admin') ?>
                </p>
                <p class="text-gray-400 text-[11px] truncate capitalize">
                    <?= esc(session('role') ?? 'Administrator') ?>
                </p>
            </div>
            <a href="<?= base_url('logout') ?>"
               class="user-logout w-8 h-8 flex items-center justify-center rounded-lg
                      hover:bg-red-50 transition-all group flex-shrink-0" title="Logout">
                <i class="fa-solid fa-arrow-right-from-bracket text-gray-400 group-hover:text-red-500 text-sm transition-colors"></i>
            </a>
        </div>
    </div>

</aside>
<!-- ── / SIDEBAR ── -->


<!-- ══════════════════════════════════════════════════════════
     MAIN WRAPPER
═══════════════════════════════════════════════════════════ -->
<div id="main-wrapper" class="lg:ml-64 min-h-screen flex flex-col">

    <!-- ══════════════════════════════════════════════════
         TOP BAR
    ═══════════════════════════════════════════════════ -->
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
                        <a href="<?= base_url('pengaturan') ?>"
                           class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-600
                                  hover:bg-gray-50 hover:text-gray-900 transition-all">
                            <i class="fa-solid fa-gear text-gray-400 w-4"></i> Pengaturan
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
    <!-- ── / TOP BAR ── -->


    <!-- ══════════════════════════════════════════════════
         PAGE CONTENT
    ═══════════════════════════════════════════════════ -->
    <main class="flex-1 p-3 sm:p-4 lg:p-6">

        <!-- Page heading -->
        <?php if (isset($page_title)): ?>
        <div class="mb-5 sm:mb-6">
            <h2 class="text-lg sm:text-xl font-bold text-gray-900"><?= esc($page_title) ?></h2>
            <?php if (isset($page_subtitle)): ?>
            <p class="text-sm text-gray-500 mt-0.5"><?= esc($page_subtitle) ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Flash: success -->
        <?php if (session()->getFlashdata('success')): ?>
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800
                    rounded-2xl px-4 py-3 mb-5 text-sm" role="alert">
            <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
        <?php endif; ?>

        <!-- Flash: error -->
        <?php if (session()->getFlashdata('error')): ?>
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800
                    rounded-2xl px-4 py-3 mb-5 text-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
        <?php endif; ?>

        <!-- ─ Section content ─ -->
        <?= $this->renderSection('content') ?>

    </main>
    <!-- ── / PAGE CONTENT ── -->


    <!-- ══════════════════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════════════════ -->
    <footer class="bg-white border-t border-gray-200 px-4 sm:px-6 py-3.5">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-1.5">
            <p class="text-xs text-gray-400 text-center sm:text-left">
                &copy; <?= date('Y') ?> <span class="font-medium text-gray-500"><?= APP_NAME ?></span>.
                Semua hak dilindungi.
            </p>
            <div class="flex items-center gap-3 sm:gap-4 text-xs text-gray-400">
                <span>v<?= APP_VERSION ?? '1.0.0' ?></span>
                <span class="text-gray-200 hidden sm:inline">|</span>
                <a href="#" class="hover:text-primary-600 transition-colors hidden sm:inline">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary-600 transition-colors hidden sm:inline">Bantuan</a>
            </div>
        </div>
    </footer>
    <!-- ── / FOOTER ── -->

</div>
<!-- ── / MAIN WRAPPER ── -->


<!-- ══════════════════════════════════════════════════════════
     JAVASCRIPT
═══════════════════════════════════════════════════════════ -->
<script>
$(document).ready(function () {

    /* ── 1. Active link highlighting ─────────────────────────────
       Compare each link's data-href with current URL path.         */
    const currentPath = window.location.pathname;
    const currentHref = window.location.href;

    // Direct nav-link (e.g. Dashboard)
    $('.nav-link[data-href]').each(function () {
        const href = $(this).data('href') || '';
        const path = href.replace(window.location.origin, '');
        if (path && currentPath === path) {
            $(this).addClass('active');
        }
    });

    // Submenu links
    $('.submenu-link[data-href]').each(function () {
        const href = $(this).data('href') || '';
        const path = href.replace(window.location.origin, '');
        if (path && currentPath.startsWith(path)) {
            $(this).addClass('active');
            // open its parent submenu
            const $sub = $(this).closest('.submenu');
            $sub.addClass('open');
            $sub.closest('.nav-item').find('> a .submenu-arrow').addClass('rotate-90');
        }
    });

    /* ── 2. Submenu accordion ────────────────────────────────────  */
    $('.nav-item[data-submenu] > a').on('click', function (e) {
        e.preventDefault();
        if ($('#sidebar').hasClass('collapsed')) return;

        const $sub   = $('#submenu-' + $(this).closest('.nav-item').data('submenu'));
        const $arrow = $(this).find('.submenu-arrow');
        const isOpen = $sub.hasClass('open');

        // close all open submenus
        $('.submenu.open').removeClass('open');
        $('.submenu-arrow').removeClass('rotate-90');

        if (!isOpen) {
            $sub.addClass('open');
            $arrow.addClass('rotate-90');
        }
    });

    /* ── 3. Mobile sidebar toggle ───────────────────────────────  */
    $('#btn-sidebar-mobile').on('click', function () {
        $('#sidebar').toggleClass('-translate-x-full');
        $('#overlay').toggleClass('hidden');
    });

    $('#overlay').on('click', function () {
        $('#sidebar').addClass('-translate-x-full');
        $('#overlay').addClass('hidden');
    });

    // close sidebar when a link inside is clicked on mobile
    $('#sidebar a[href]:not([href="#"])').on('click', function () {
        if ($(window).width() < 1024) {
            $('#sidebar').addClass('-translate-x-full');
            $('#overlay').addClass('hidden');
        }
    });

    /* ── 4. Desktop sidebar collapse ─────────────────────────────  */
    let collapsed = false;
    $('#btn-sidebar-desktop').on('click', function () {
        collapsed = !collapsed;
        if (collapsed) {
            $('#sidebar').addClass('collapsed').css('width', '4.5rem');
            $('#main-wrapper').css('margin-left', '4.5rem');
            // close any open submenu
            $('.submenu.open').removeClass('open');
            $('.submenu-arrow').removeClass('rotate-90');
        } else {
            $('#sidebar').removeClass('collapsed').css('width', '16rem');
            $('#main-wrapper').css('margin-left', '16rem');
        }
    });

    /* ── 5. Notification dropdown ────────────────────────────────  */
    $('#btn-notif').on('click', function (e) {
        e.stopPropagation();
        $('#notif-dropdown').toggleClass('hidden');
        $('#profile-dropdown').addClass('hidden');
    });

    /* ── 6. Profile dropdown ─────────────────────────────────────  */
    $('#btn-profile').on('click', function (e) {
        e.stopPropagation();
        $('#profile-dropdown').toggleClass('hidden');
        $('#notif-dropdown').addClass('hidden');
    });

    /* ── 7. Close dropdowns on outside click ─────────────────────  */
    $(document).on('click', function () {
        $('#profile-dropdown, #notif-dropdown').addClass('hidden');
    });
    $('#profile-dropdown, #notif-dropdown').on('click', function (e) {
        e.stopPropagation();
    });

    /* ── 8. Responsive: re-apply margin on resize ────────────────  */
    $(window).on('resize', function () {
        if ($(window).width() >= 1024 && !collapsed) {
            $('#main-wrapper').css('margin-left', '16rem');
        } else if ($(window).width() < 1024) {
            $('#main-wrapper').css('margin-left', '');
            $('#sidebar').addClass('-translate-x-full');
            $('#overlay').addClass('hidden');
        }
    });

});
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
