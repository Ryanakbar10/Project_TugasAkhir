<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Presensi SMAN 1 Mranggen' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-100 font-sans text-slate-900">
    @php
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
        $adminNavClass = 'group flex whitespace-nowrap rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white lg:items-center lg:gap-3';
        $adminActiveClass = 'bg-white text-slate-950 shadow-sm shadow-slate-950/20 hover:bg-white hover:text-slate-950';
        $avatarUrl = auth()->check() ? auth()->user()->profile_photo_url : null;
    @endphp
    <div class="min-h-dvh lg:flex">
        <div class="sticky top-0 z-40 flex items-center justify-between border-b border-slate-800 bg-slate-950 px-4 py-3 text-white lg:hidden">
            <div class="flex items-center gap-3">
                <img class="h-10 w-10 rounded-xl bg-white p-1.5" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <div class="text-sm font-bold leading-tight">Presensi<br>SMAN 1 Mranggen</div>
            </div>
            <button id="mobile-menu-open" class="flex h-12 w-12 shrink-0 flex-col items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/5 shadow-sm transition hover:bg-white/10" type="button" aria-label="Buka menu">
                <span class="block h-0.5 w-6 rounded-full bg-white"></span>
                <span class="block h-0.5 w-6 rounded-full bg-white"></span>
                <span class="block h-0.5 w-6 rounded-full bg-white"></span>
            </button>
        </div>

        <div id="mobile-menu-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

        <aside id="app-sidebar" class="{{ $isAdmin ? 'fixed inset-y-0 left-0 z-50 w-72 -translate-x-full bg-slate-950 text-white transition-transform duration-200 lg:translate-x-0 lg:border-r lg:border-white/10' : 'fixed inset-y-0 left-0 z-50 w-72 -translate-x-full bg-slate-950 text-white transition-transform duration-200 lg:translate-x-0' }} lg:fixed lg:inset-y-0 lg:left-0">
            <div class="{{ $isAdmin ? 'flex items-center gap-3 border-b border-white/10 px-4 py-4 sm:px-5 lg:px-6' : 'flex items-center gap-3 border-b border-white/10 px-4 py-4 sm:px-5 lg:block lg:px-6 lg:py-5' }}">
                <img class="{{ $isAdmin ? 'h-12 w-12 rounded-2xl bg-white p-1.5 shadow-lg shadow-blue-950/30' : 'h-11 w-11 rounded-xl bg-white p-1.5 lg:mb-4' }}" src="{{ asset('images/image.png') }}" alt="Logo SMA Negeri 1 Mranggen">
                <div>
                    <div class="text-lg font-bold leading-tight">Presensi<br class="{{ $isAdmin ? 'hidden' : 'hidden lg:block' }}"> SMAN 1 Mranggen</div>
                    @if($isAdmin)
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wide text-blue-200">Panel Admin</div>
                    @endif
                </div>
                <button id="mobile-menu-close" class="ml-auto flex h-10 w-10 items-center justify-center rounded-xl text-2xl text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" type="button" aria-label="Tutup menu">&times;</button>
            </div>

            @auth
                <nav class="{{ $isAdmin ? 'space-y-1.5 overflow-y-auto px-5 py-4' : 'space-y-1 overflow-y-auto px-5 py-4' }}">
                    @if(auth()->user()->role === 'admin')
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.dashboard') ? $adminActiveClass : '' }}" href="{{ route('admin.dashboard') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">D</span>Dashboard</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.users.*') ? $adminActiveClass : '' }}" href="{{ route('admin.users.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">U</span>User</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.gurus.*') ? $adminActiveClass : '' }}" href="{{ route('admin.gurus.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">G</span>Guru</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.siswas.*') ? $adminActiveClass : '' }}" href="{{ route('admin.siswas.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">S</span>Siswa</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.kelas.*') ? $adminActiveClass : '' }}" href="{{ route('admin.kelas.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">K</span>Kelas</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.mata-pelajarans.*') ? $adminActiveClass : '' }}" href="{{ route('admin.mata-pelajarans.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">M</span>Mata Pelajaran</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.jadwals.*') ? $adminActiveClass : '' }}" href="{{ route('admin.jadwals.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">J</span>Jadwal</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('laporan.*') ? $adminActiveClass : '' }}" href="{{ route('laporan.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">L</span>Laporan</a>
                        <a class="{{ $adminNavClass }} {{ request()->routeIs('admin.activity-logs.*') ? $adminActiveClass : '' }}" href="{{ route('admin.activity-logs.index') }}"><span class="hidden h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-xs lg:flex">A</span>Log Aktivitas</a>
                    @elseif(auth()->user()->role === 'guru')
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('guru.dashboard') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('guru.dashboard') }}">Dashboard</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('guru.siswa') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('guru.siswa') }}">Data Siswa</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('guru.jadwal') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('guru.jadwal') }}">Jadwal</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('guru.sesi*') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('guru.sesi') }}">Sesi Presensi</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('guru.presensi') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('guru.presensi') }}">Data Presensi</a>
                    @else
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('siswa.dashboard') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('siswa.dashboard') }}">Dashboard</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('siswa.jadwal') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('siswa.jadwal') }}">Jadwal</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('siswa.scan') || request()->routeIs('siswa.presensi.scan') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('siswa.scan') }}">Scan QR</a>
                        <a class="block whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white {{ request()->routeIs('siswa.riwayat') ? 'bg-blue-600 text-white' : '' }}" href="{{ route('siswa.riwayat') }}">Riwayat</a>
                    @endif

                    <form id="logout-form" class="lg:pt-3" method="post" action="{{ route('logout') }}">
                        @csrf
                        <button id="logout-trigger" class="block w-full whitespace-nowrap rounded-xl border border-red-300/40 bg-red-600/90 px-3 py-2.5 text-left text-sm font-semibold text-white shadow-sm shadow-red-950/10 transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300/30 lg:text-center" type="button">Logout</button>
                    </form>
                </nav>
            @endauth
        </aside>

        <main class="{{ $isAdmin ? 'min-w-0 flex-1 bg-slate-100 px-3 py-5 sm:px-6 lg:ml-72 lg:px-8 lg:py-8' : 'min-w-0 flex-1 px-3 py-5 sm:px-6 lg:ml-72 lg:px-8 lg:py-8' }}">
            <header class="mb-6 flex items-start justify-between gap-4">
                <div class="min-w-0">
                    @if($isAdmin)
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Sistem Presensi Online</p>
                    @endif
                    <h1 class="text-2xl font-bold tracking-normal text-slate-950 sm:text-4xl">{{ $title ?? 'Dashboard' }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $isAdmin ? 'Kelola data master, presensi, dan laporan sekolah.' : (auth()->user()->name ?? '') }}</p>
                </div>

                @auth
                    @if($isAdmin)
                        <div class="flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 text-slate-900 shadow-sm shadow-slate-950/5 sm:w-auto">
                            @if($avatarUrl)
                                <img class="h-11 w-11 shrink-0 rounded-full object-cover" src="{{ $avatarUrl }}" alt="Foto profil {{ auth()->user()->name }}">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-600 text-base font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="min-w-0">
                                <strong class="block truncate text-sm">{{ auth()->user()->name }}</strong>
                                <span class="block text-sm text-slate-500">Administrator</span>
                            </span>
                        </div>
                    @elseif(in_array(auth()->user()->role, ['guru', 'siswa'], true))
                        <a class="ml-auto flex shrink-0 items-center gap-3 rounded-2xl border border-slate-200 bg-white p-2 text-slate-900 shadow-sm shadow-slate-950/5 transition hover:border-blue-200 hover:bg-blue-50 sm:p-3" href="{{ auth()->user()->role === 'guru' ? route('guru.profil') : route('siswa.profil') }}">
                            @if($avatarUrl)
                                <img class="h-10 w-10 shrink-0 rounded-full object-cover sm:h-11 sm:w-11" src="{{ $avatarUrl }}" alt="Foto profil {{ auth()->user()->name }}">
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-600 text-base font-bold text-white sm:h-11 sm:w-11">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="hidden min-w-0 sm:block">
                                <strong class="block truncate text-sm">{{ auth()->user()->name }}</strong>
                                <span class="block text-sm text-slate-500">{{ ucfirst(auth()->user()->role) }} - Profil</span>
                            </span>
                        </a>
                    @endif
                @endauth
            </header>

            @if(session('success'))
                <div class="alert ok">{{ session('success') }}</div>
            @endif

            @if($errors->any() && ! request()->routeIs('siswa.scan'))
                <div class="alert err">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @auth
        <div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/55 px-5 backdrop-blur-sm">
            <div class="w-full max-w-sm rounded-[2rem] bg-white p-7 text-slate-950 shadow-2xl shadow-slate-950/25">
                <h2 class="text-xl font-semibold">Keluar</h2>
                <p class="mt-6 text-lg leading-relaxed text-slate-700">Apakah Anda yakin ingin logout?</p>
                <div class="mt-8 flex items-center justify-end gap-8">
                    <button id="logout-confirm" class="text-base font-bold text-red-700 transition hover:text-red-800" type="button">Ya</button>
                    <button id="logout-cancel" class="text-base font-bold text-slate-700 transition hover:text-slate-950" type="button">Tidak</button>
                </div>
            </div>
        </div>

        <script>
        const logoutForm = document.getElementById('logout-form');
        const logoutTrigger = document.getElementById('logout-trigger');
        const logoutModal = document.getElementById('logout-modal');
        const logoutConfirm = document.getElementById('logout-confirm');
        const logoutCancel = document.getElementById('logout-cancel');
        const mobileMenuOpen = document.getElementById('mobile-menu-open');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');
        const appSidebar = document.getElementById('app-sidebar');

        function openMobileMenu() {
            appSidebar?.classList.remove('-translate-x-full');
            mobileMenuBackdrop?.classList.remove('hidden');
        }

        function closeMobileMenu() {
            appSidebar?.classList.add('-translate-x-full');
            mobileMenuBackdrop?.classList.add('hidden');
        }

        function openLogoutModal() {
            logoutModal.classList.remove('hidden');
            logoutModal.classList.add('flex');
        }

        function closeLogoutModal() {
            logoutModal.classList.add('hidden');
            logoutModal.classList.remove('flex');
        }

        logoutTrigger?.addEventListener('click', openLogoutModal);
        logoutCancel?.addEventListener('click', closeLogoutModal);
        logoutConfirm?.addEventListener('click', () => logoutForm.submit());
        mobileMenuOpen?.addEventListener('click', openMobileMenu);
        mobileMenuClose?.addEventListener('click', closeMobileMenu);
        mobileMenuBackdrop?.addEventListener('click', closeMobileMenu);
        appSidebar?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
        logoutModal?.addEventListener('click', (event) => {
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeLogoutModal();
                closeMobileMenu();
            }
        });
        </script>
    @endauth
</body>
</html>
