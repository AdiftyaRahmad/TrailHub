<nav x-data="{ open: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 12"
     :class="scrolled ? 'bg-white/95 shadow-md border-[#dae5e0]' : 'bg-white/90 shadow-xs border-gray-100'"
     class="sticky top-0 z-50 backdrop-blur-md border-b transition-all duration-300">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20 items-center">
            <!-- Left Side: Brand Logo & Main Nav Links -->
            <div class="flex items-center gap-6 lg:gap-10">
                <!-- TRAILHUB Brand Logo -->
                <a href="{{ route('home') }}" class="font-black text-2xl text-[#164a3a] tracking-tight hover:text-[#059669] transition-colors">
                    TRAILHUB
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-6 lg:gap-8">
                    <a href="{{ route('home') }}" 
                       class="text-sm transition-colors py-1 {{ request()->routeIs('home') ? 'font-bold text-[#164a3a] border-b-2 border-[#164a3a]' : 'font-semibold text-[#3f5249] hover:text-[#164a3a]' }}">
                        Home
                    </a>
                    <a href="{{ route('events.index') }}" 
                       class="text-sm transition-colors py-1 {{ request()->routeIs('events.*') ? 'font-bold text-[#164a3a] border-b-2 border-[#164a3a]' : 'font-semibold text-[#3f5249] hover:text-[#164a3a]' }}">
                        Events
                    </a>
                    <a href="{{ route('favorites.index') }}" 
                       class="text-sm transition-colors py-1 {{ request()->routeIs('favorites.*') ? 'font-bold text-[#164a3a] border-b-2 border-[#164a3a]' : 'font-semibold text-[#3f5249] hover:text-[#164a3a]' }}">
                        Favorit
                    </a>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" 
                               class="text-sm transition-colors py-1 {{ request()->routeIs('admin.*') ? 'font-bold text-[#059669] border-b-2 border-[#059669]' : 'font-bold text-[#164a3a] hover:text-[#059669]' }}">
                                Admin Dashboard
                            </a>
                        @elseif(auth()->user()->role === 'organizer')
                            <a href="{{ route('organizer.dashboard') }}" 
                               class="text-sm transition-colors py-1 {{ request()->routeIs('organizer.*') ? 'font-bold text-[#059669] border-b-2 border-[#059669]' : 'font-bold text-[#164a3a] hover:text-[#059669]' }}">
                                Organizer Dashboard
                            </a>
                        @elseif(auth()->user()->role === 'officer')
                            <a href="{{ route('officer.portal') }}" 
                               class="text-sm transition-colors py-1 {{ request()->routeIs('officer.*') ? 'font-bold text-[#059669] border-b-2 border-[#059669]' : 'font-bold text-[#164a3a] hover:text-[#059669]' }}">
                                Petugas Mobile
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" 
                               class="text-sm transition-colors py-1 {{ request()->routeIs('dashboard') ? 'font-bold text-[#059669] border-b-2 border-[#059669]' : 'font-bold text-[#164a3a] hover:text-[#059669]' }}">
                                Tiket Saya
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side: Login, Register & User Dropdown -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <!-- User Dropdown Menu -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2.5 pl-3 pr-1.5 py-1.5 rounded-full bg-[#ebf5ef] hover:bg-[#d8ede2] border border-[#cde0d5] text-sm font-bold text-[#10241c] hover:text-[#164a3a] transition-all focus:outline-none cursor-pointer">
                                <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                                <div title="Menu Profil" class="w-8 h-8 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-black text-xs shadow-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile Saya') }}
                            </x-dropdown-link>

                            @if(Auth::user()->role === 'user')
                                <x-dropdown-link :href="route('organizer.register-form')">
                                    {{ __('Daftar Jadi Organizer') }}
                                </x-dropdown-link>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <!-- Guest Links -->
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#3f5249] hover:text-[#164a3a] px-3 py-2 rounded-full transition-colors">
                        Login
                    </a>
                    
                    <a href="{{ route('register') }}" class="bg-[#164a3a] hover:bg-[#003325] text-white font-semibold text-xs px-5 py-2.5 rounded-full shadow-sm hover:shadow-md transition-all inline-flex items-center gap-1.5">
                        <span>Register</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Menu Button -->
            <div class="flex items-center md:hidden">
                <button @click="open = ! open"
                        :aria-expanded="open.toString()"
                        aria-label="Toggle Menu"
                        class="p-2.5 rounded-xl text-[#164a3a] bg-[#ebf5ef] hover:bg-[#d8ede2] focus:outline-none transition-colors active:scale-95">
                    <svg class="h-6 w-6 transition-transform duration-200" :class="open ? 'rotate-90' : ''" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.outside="open = false"
         class="md:hidden bg-white/95 backdrop-blur-md border-t border-[#dae5e0] shadow-lg">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Home
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')">
                Events
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.*')">
                Favorit
            </x-responsive-nav-link>
            @auth
                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                        Dashboard Admin
                    </x-responsive-nav-link>
                @elseif(auth()->user()->role === 'organizer')
                    <x-responsive-nav-link :href="route('organizer.dashboard')" :active="request()->routeIs('organizer.*')">
                        Dashboard Organizer
                    </x-responsive-nav-link>
                @elseif(auth()->user()->role === 'officer')
                    <x-responsive-nav-link :href="route('officer.portal')" :active="request()->routeIs('officer.*')">
                        Petugas Mobile
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Tiket Saya
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        @auth
            <div class="pt-4 pb-3 border-t border-gray-100 px-4 space-y-1">
                <div class="font-bold text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-500 mb-2">{{ Auth::user()->email }}</div>
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile Saya
                </x-responsive-nav-link>
                @if(Auth::user()->role === 'user')
                    <x-responsive-nav-link :href="route('organizer.register-form')">
                        Daftar Jadi Organizer
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        @else
            <div class="pt-4 pb-3 border-t border-gray-100 px-4 space-y-2">
                <a href="{{ route('login') }}" class="block text-center w-full py-2 font-bold text-gray-700 border rounded-xl">Login</a>
                <a href="{{ route('register') }}" class="block text-center w-full py-2 font-bold text-white bg-[#164a3a] rounded-xl shadow">Register</a>
            </div>
        @endauth
    </div>
</nav>
