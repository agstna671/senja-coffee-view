<nav x-data="{ open: false }" style="background-color: #182620;" class="border-b border-white/10 text-white">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-senja.jpg') }}"
                         alt="Logo Senja Coffee View"
                         class="w-9 h-9 rounded-full object-cover shrink-0 border border-white/15">
                    <a href="{{ route('dashboard') }}" class="font-bold text-base tracking-tight text-white hover:text-[#F2A672] transition">
                        Senja Coffee View
                    </a>
                    <span class="hidden md:inline-block text-[10px] font-semibold uppercase tracking-widest px-2 py-0.5 rounded bg-white/10 text-stone-300">
                        Admin
                    </span>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden sm:flex sm:items-center sm:ms-10 sm:space-x-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#D97736] text-white font-semibold shadow-sm' : 'text-stone-300 hover:text-white hover:bg-white/10' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#D97736] text-white font-semibold shadow-sm' : 'text-stone-300 hover:text-white hover:bg-white/10' }}">
                        Kategori
                    </a>
                    <a href="{{ route('admin.menus.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.menus.*') ? 'bg-[#D97736] text-white font-semibold shadow-sm' : 'text-stone-300 hover:text-white hover:bg-white/10' }}">
                        Menu
                    </a>
                    <a href="{{ route('admin.galleries.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.galleries.*') ? 'bg-[#D97736] text-white font-semibold shadow-sm' : 'text-stone-300 hover:text-white hover:bg-white/10' }}">
                        Galeri
                    </a>
                    <a href="{{ route('admin.cafe.edit') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.cafe.*') ? 'bg-[#D97736] text-white font-semibold shadow-sm' : 'text-stone-300 hover:text-white hover:bg-white/10' }}">
                        Profil Kedai
                    </a>
                </div>
            </div>

            <!-- Right Actions & Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <a href="{{ route('home') }}" target="_blank"
                   class="px-3 py-1.5 rounded-lg border border-white/15 bg-white/5 text-xs font-medium text-stone-200 hover:bg-white/15 hover:text-white transition">
                    Lihat Web &nearr;
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-white/15 text-sm leading-4 font-medium rounded-lg text-stone-200 bg-white/5 hover:bg-white/10 hover:text-white focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1.5">
                                <svg class="fill-current h-4 w-4 text-stone-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('home')">
                            Lihat Website
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            Akun Admin
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Keluar (Log Out)
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (HP) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-stone-300 hover:text-white hover:bg-white/10 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-[#14201B]">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-[#D97736] text-white' : 'text-stone-300 hover:bg-white/10' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-[#D97736] text-white' : 'text-stone-300 hover:bg-white/10' }}">
                Kategori
            </a>
            <a href="{{ route('admin.menus.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.menus.*') ? 'bg-[#D97736] text-white' : 'text-stone-300 hover:bg-white/10' }}">
                Menu
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.galleries.*') ? 'bg-[#D97736] text-white' : 'text-stone-300 hover:bg-white/10' }}">
                Galeri
            </a>
            <a href="{{ route('admin.cafe.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.cafe.*') ? 'bg-[#D97736] text-white' : 'text-stone-300 hover:bg-white/10' }}">
                Profil Kedai
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-white/10 px-4">
            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
            <div class="font-medium text-xs text-stone-400">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('home') }}" class="block py-2 text-sm text-stone-300 hover:text-white">
                    Lihat Website
                </a>
                <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-stone-300 hover:text-white">
                    Akun Admin
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 text-sm text-red-400 hover:text-red-300">
                        Keluar (Log Out)
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>