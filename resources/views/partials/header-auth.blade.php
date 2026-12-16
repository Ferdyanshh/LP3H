<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-3">

            <div class="flex shrink-0 items-center gap-3 sm:gap-4">
                <img src="{{ asset('img/Logo-Halal.png') }}" alt="HALAL Indonesia" class="h-11 w-auto">
                <div class="border-l-2 border-gray-300 pl-3 sm:pl-4">
                    <div class="text-gray-900 font-semibold">LP3H</div>
                    <div class="text-gray-600 text-sm">Telkom University</div>
                </div>
            </div>

            <nav class="ml-4 flex flex-wrap items-center justify-end gap-1" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('dashboard') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Beranda</a>

                @if (auth()->user()->canManageTraining())
                    <a href="{{ route('evaluasi') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('evaluasi*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Evaluasi</a>
                    <a href="{{ route('penilaian') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('penilaian*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Penilaian</a>
                    <a href="{{ route('jadwal') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('jadwal*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Jadwal</a>
                @endif
                @if (auth()->user()->canManageFinance())
                    <a href="{{ route('keuangan.index') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('keuangan.*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Keuangan</a>
                @endif
                @if (auth()->user()->role === \App\Models\User::ROLE_PESERTA)
                    <a href="{{ route('module') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('module') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Module</a>

                    <div class="relative">
                        <button type="button" id="testButton" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none text-gray-700 transition-colors hover:bg-gray-50 hover:text-purple-700">
                            Test <span class="text-sm">&#9660;</span>
                        </button>
                        <div id="testDropdown" class="absolute left-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden">
                            <a href="{{ route('pre_test') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Pre-Test</a>
                            <a href="{{ route('post_test') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Post-Test</a>
                        </div>
                    </div>
                    <a href="{{ route('uji_praktik') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('uji_praktik') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Uji Praktik</a>
                    <a href="{{ route('kontak_us') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('kontak_us') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Kontak</a>
                @endif

                @if (auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('admin.pengguna.*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Pengguna</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none transition-colors {{ request()->routeIs('profile.*') ? 'bg-purple-50 text-purple-800' : 'text-gray-700 hover:bg-gray-50 hover:text-purple-700' }}">Profil</a>

                <form method="POST" action="{{ route('logout_user') }}" class="m-0 flex items-center">
                    @csrf
                    <button type="submit" class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium leading-none text-yellow-600 transition-colors hover:bg-yellow-50 hover:text-yellow-700">Logout</button>
                </form>
            </nav>
        </div>
    </div>
</header>

<script>
    (function () {
        const testButton = document.getElementById('testButton');
        const testDropdown = document.getElementById('testDropdown');
        if (!testButton || !testDropdown) return;

        testButton.addEventListener('click', function (event) {
            event.stopPropagation();
            testDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function (event) {
            if (!testButton.contains(event.target) && !testDropdown.contains(event.target)) {
                testDropdown.classList.add('hidden');
            }
        });
    })();
</script>
