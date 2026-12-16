<header class="sticky top-0 z-50 bg-white shadow-md">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 items-center justify-between gap-4 py-2">
            <a href="{{ route('index') }}" class="flex shrink-0 items-center gap-3 sm:gap-4" aria-label="LP3H Telkom University, Beranda">
                <img src="{{ asset('img/Logo-Halal.png') }}" alt="HALAL Indonesia" class="h-11 w-auto">
                <span class="border-l-2 border-gray-300 pl-3 sm:pl-4">
                    <span class="block font-semibold leading-tight text-gray-900">LP3H</span>
                    <span class="block text-sm leading-tight text-gray-600">Telkom University</span>
                </span>
            </a>

            <button type="button" id="guestNavToggle" class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 md:hidden" aria-expanded="false" aria-controls="guestNavMenu">
                Menu
            </button>

            <div id="guestNavMenu" class="absolute left-0 right-0 top-full hidden border-t border-gray-100 bg-white p-4 shadow-md md:static md:flex md:items-center md:justify-end md:gap-4 md:border-0 md:p-0 md:shadow-none">
                <nav class="flex flex-col gap-1 md:flex-row md:items-center" aria-label="Navigasi utama">
                    <a href="{{ route('index') }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('index') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Beranda</a>
                    <a href="{{ route('tentang') }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('tentang') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Tentang</a>
                    <a href="{{ route('layanan') }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('layanan') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Layanan</a>
                    <a href="{{ route('kontak') }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('kontak') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Kontak</a>
                </nav>

                <div class="mt-3 flex gap-2 border-t border-gray-100 pt-3 md:mt-0 md:border-0 md:pt-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-purple-700 px-4 py-2 text-sm font-medium leading-none text-white hover:bg-purple-800">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-yellow-400 px-4 py-2 text-sm font-medium leading-none text-gray-900 hover:bg-yellow-500">Login</a>
                        <a href="{{ route('daftar') }}" class="inline-flex items-center rounded-lg bg-purple-700 px-4 py-2 text-sm font-medium leading-none text-white hover:bg-purple-800">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const toggle = document.getElementById('guestNavToggle');
        const menu = document.getElementById('guestNavMenu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function () {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            menu.classList.toggle('hidden', isExpanded);
        });
    })();
</script>
