<header class="sticky top-0 z-50 border-b border-gray-200 bg-white shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 items-center justify-between gap-4 py-2">
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3 sm:gap-4" aria-label="LP3H Telkom University, Beranda">
                <img src="{{ asset('img/Logo-Halal.png') }}" alt="HALAL Indonesia" class="h-11 w-auto">
                <span class="border-l-2 border-gray-300 pl-3 sm:pl-4">
                    <span class="block font-semibold leading-tight text-gray-900">LP3H</span>
                    <span class="block text-sm leading-tight text-gray-600">Telkom University</span>
                </span>
            </a>

            <button type="button" id="authNavToggle" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-purple-100 md:hidden" aria-expanded="false" aria-controls="authNavMenu">
                Menu
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.09 1.03l-4.25 4.3a.75.75 0 01-1.08 0l-4.25-4.3a.75.75 0 01.02-1.05z" clip-rule="evenodd" /></svg>
            </button>

            <div id="authNavMenu" class="absolute left-0 right-0 top-full hidden border-t border-gray-100 bg-white p-4 shadow-lg md:static md:flex md:items-center md:justify-end md:gap-2 md:border-0 md:p-0 md:shadow-none">
                <nav class="flex flex-col gap-1 md:flex-row md:items-center md:gap-1" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Beranda</a>

                    @if (auth()->user()->canManageTraining())
                        <div class="relative" data-nav-dropdown>
                            <button type="button" class="inline-flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition-colors hover:bg-gray-50 hover:text-purple-700 md:w-auto {{ request()->routeIs('evaluasi*', 'penilaian*', 'jadwal*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700' }}" data-nav-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                                Pelatihan
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.09 1.03l-4.25 4.3a.75.75 0 01-1.08 0l-4.25-4.3a.75.75 0 01.02-1.05z" clip-rule="evenodd" /></svg>
                            </button>
                            <div class="mt-1 hidden w-full rounded-xl border border-gray-200 bg-white p-1 shadow-lg md:absolute md:right-0 md:top-full md:z-50 md:mt-2 md:w-56" data-nav-dropdown-menu>
                                <a href="{{ route('evaluasi') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Hasil Tes Peserta</a>
                                <a href="{{ route('penilaian') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Penilaian Tugas</a>
                                <a href="{{ route('jadwal') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Jadwal</a>
                            </div>
                        </div>
                    @elseif (auth()->user()->role === \App\Models\User::ROLE_PESERTA)
                        <div class="relative" data-nav-dropdown>
                            <button type="button" class="inline-flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-purple-700 md:w-auto" data-nav-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                                Pelatihan
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.09 1.03l-4.25 4.3a.75.75 0 01-1.08 0l-4.25-4.3a.75.75 0 01.02-1.05z" clip-rule="evenodd" /></svg>
                            </button>
                            <div class="mt-1 hidden w-full rounded-xl border border-gray-200 bg-white p-1 shadow-lg md:absolute md:left-0 md:top-full md:z-50 md:mt-2 md:w-52" data-nav-dropdown-menu>
                                <a href="{{ route('module') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Materi</a>
                                <a href="{{ route('pre_test') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Pre-Test</a>
                                <a href="{{ route('post_test') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Post-Test</a>
                                <a href="{{ route('uji_praktik') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Uji Praktik</a>
                                <a href="{{ route('kontak_us') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Kontak</a>
                            </div>
                        </div>
                    @endif

                    @if (auth()->user()->canManageFinance())
                        <a href="{{ route('keuangan.index') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('keuangan.*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Keuangan</a>
                    @endif

                    @if (auth()->user()->isSuperAdmin())
                        <div class="relative" data-nav-dropdown>
                            <button type="button" class="inline-flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition-colors hover:bg-gray-50 hover:text-purple-700 md:w-auto {{ request()->routeIs('admin.pengguna.*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700' }}" data-nav-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                                Administrasi
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.09 1.03l-4.25 4.3a.75.75 0 01-1.08 0l-4.25-4.3a.75.75 0 01.02-1.05z" clip-rule="evenodd" /></svg>
                            </button>
                            <div class="mt-1 hidden w-full rounded-xl border border-gray-200 bg-white p-1 shadow-lg md:absolute md:right-0 md:top-full md:z-50 md:mt-2 md:w-52" data-nav-dropdown-menu>
                                <a href="{{ route('admin.pengguna.index') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Kelola Pengguna</a>
                            </div>
                        </div>
                    @endif
                </nav>

                <div class="mt-3 border-t border-gray-100 pt-3 md:mt-0 md:border-0 md:pt-0">
                    <div class="relative" data-nav-dropdown>
                        <button type="button" class="inline-flex w-full items-center justify-between gap-3 rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-purple-100 md:w-auto" data-nav-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/'.auth()->user()->profile_photo_path) }}" alt="" class="h-7 w-7 rounded-full object-cover">
                            @else
                                <span class="grid h-7 w-7 place-items-center rounded-full bg-purple-100 text-xs font-bold text-purple-800" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="max-w-32 truncate">Akun</span>
                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.09 1.03l-4.25 4.3a.75.75 0 01-1.08 0l-4.25-4.3a.75.75 0 01.02-1.05z" clip-rule="evenodd" /></svg>
                        </button>
                        <div class="mt-1 hidden w-full rounded-xl border border-gray-200 bg-white p-1 shadow-lg md:absolute md:right-0 md:top-full md:z-50 md:mt-2 md:w-48" data-nav-dropdown-menu>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-800">Profil saya</a>
                            <form method="POST" action="{{ route('logout_user') }}" class="m-0">
                                @csrf
                                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const navToggle = document.getElementById('authNavToggle');
        const navMenu = document.getElementById('authNavMenu');
        const dropdowns = Array.from(document.querySelectorAll('[data-nav-dropdown]'));

        function closeDropdown(dropdown) {
            const toggle = dropdown.querySelector('[data-nav-dropdown-toggle]');
            const menu = dropdown.querySelector('[data-nav-dropdown-menu]');
            menu?.classList.add('hidden');
            toggle?.setAttribute('aria-expanded', 'false');
        }

        dropdowns.forEach((dropdown) => {
            const toggle = dropdown.querySelector('[data-nav-dropdown-toggle]');
            const menu = dropdown.querySelector('[data-nav-dropdown-menu]');

            toggle?.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                dropdowns.forEach(closeDropdown);
                if (!isOpen) {
                    menu?.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            });
        });

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
                navToggle.setAttribute('aria-expanded', String(!isOpen));
                navMenu.classList.toggle('hidden', isOpen);
                if (isOpen) dropdowns.forEach(closeDropdown);
            });
        }

        document.addEventListener('click', (event) => {
            dropdowns.forEach((dropdown) => {
                if (!dropdown.contains(event.target)) closeDropdown(dropdown);
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            dropdowns.forEach((dropdown) => {
                const toggle = dropdown.querySelector('[data-nav-dropdown-toggle]');
                const isOpen = toggle?.getAttribute('aria-expanded') === 'true';
                closeDropdown(dropdown);
                if (isOpen) toggle?.focus();
            });
        });
    })();
</script>
