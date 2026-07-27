<nav x-data="{ open: false }" class="bg-white border-b border-slate-200/80 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo & Brand --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                            <x-application-logo class="block h-9 w-auto fill-current text-indigo-600"/>
                        </a>
                    @endrole

                    @role('kepala')
                        <a href="{{ route('kepala.dashboard') }}" class="flex items-center gap-2">
                            <x-application-logo class="block h-9 w-auto fill-current text-indigo-600"/>
                        </a>
                    @endrole

                    @role('mahasiswa')
                        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2">
                            <x-application-logo class="block h-9 w-auto fill-current text-indigo-600"/>
                        </a>
                    @endrole
                </div>

                {{-- Desktop Navigation Links --}}
                <div class="hidden sm:flex sm:items-center sm:ms-8 space-x-2">

                    {{-- Admin Navigation --}}
                    @role('admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('admin.mahasiswa.index')" :active="request()->routeIs('admin.mahasiswa.*')">
                            Mahasiswa
                        </x-nav-link>

                        <x-nav-link :href="route('admin.kategori-penggunaan.index')" :active="request()->routeIs('admin.kategori-penggunaan.*')">
                            Kategori
                        </x-nav-link>

                        <x-nav-link :href="route('monitoring.penggunaan-beasiswa.index')" :active="request()->routeIs('monitoring.*')">
                            Monitoring
                        </x-nav-link>

                        <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                            Laporan
                        </x-nav-link>
                    @endrole

                    {{-- Kepala Dinas Navigation --}}
                    @role('kepala')
                        <x-nav-link :href="route('kepala.dashboard')" :active="request()->routeIs('kepala.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('monitoring.penggunaan-beasiswa.index')" :active="request()->routeIs('monitoring.*')">
                            Monitoring
                        </x-nav-link>

                        <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                            Laporan
                        </x-nav-link>
                    @endrole

                    {{-- Mahasiswa Navigation --}}
                    @role('mahasiswa')
                        <x-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('mahasiswa.biodata.index')" :active="request()->routeIs('mahasiswa.biodata.*')">
                            Biodata & Dokumen
                        </x-nav-link>

                        <x-nav-link :href="route('mahasiswa.penggunaan-beasiswa.index')" :active="request()->routeIs('mahasiswa.penggunaan-beasiswa.*')">
                            Penggunaan Dana
                        </x-nav-link>
                    @endrole

                </div>
            </div>

            {{-- Settings & Profile Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-xl hover:bg-slate-100 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs border border-indigo-200">
                                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                            </div>
                            <div class="text-left hidden md:block">
                                <div class="font-semibold text-xs text-slate-800 leading-tight">
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="text-[10px] text-indigo-600 font-semibold uppercase tracking-wider">
                                    {{ Auth::user()->roles->first()?->name ?? '-' }}
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="font-bold text-slate-900 text-xs leading-tight">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5 truncate">
                                {{ Auth::user()->email }}
                            </p>
                            <span class="inline-block mt-2 px-2 py-0.5 text-[10px] font-bold bg-indigo-50 text-indigo-700 rounded-md border border-indigo-100">
                                {{ strtoupper(Auth::user()->roles->first()?->name ?? '-') }}
                            </span>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')" class="text-xs">
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-xs text-rose-600 font-semibold hover:bg-rose-50">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger Menu for Mobile --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'inline-flex': open, 'hidden': ! open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Responsive Mobile Menu --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1">
            @role('admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.mahasiswa.index')" :active="request()->routeIs('admin.mahasiswa.*')">
                    Mahasiswa
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.kategori-penggunaan.index')" :active="request()->routeIs('admin.kategori-penggunaan.*')">
                    Kategori
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('monitoring.penggunaan-beasiswa.index')" :active="request()->routeIs('monitoring.*')">
                    Monitoring
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                    Laporan
                </x-responsive-nav-link>
            @endrole

            @role('kepala')
                <x-responsive-nav-link :href="route('kepala.dashboard')" :active="request()->routeIs('kepala.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('monitoring.penggunaan-beasiswa.index')" :active="request()->routeIs('monitoring.*')">
                    Monitoring
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                    Laporan
                </x-responsive-nav-link>
            @endrole

            @role('mahasiswa')
                <x-responsive-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.biodata.index')" :active="request()->routeIs('mahasiswa.biodata.*')">
                    Biodata & Dokumen
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.penggunaan-beasiswa.index')" :active="request()->routeIs('mahasiswa.penggunaan-beasiswa.*')">
                    Penggunaan Dana
                </x-responsive-nav-link>
            @endrole
        </div>

        {{-- Mobile User Options --}}
        <div class="pt-4 pb-3 border-t border-slate-100 bg-slate-50/50">
            <div class="px-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs border border-indigo-200">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil Saya
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600 font-semibold">
                        Logout
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>