@props(['title' => 'Admin Panel'])

<x-app-layout>
    <div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)] w-full bg-[#f4f9f6]">
        <!-- Desktop Sidebar Navigation -->
        <aside class="w-64 bg-white hidden lg:flex flex-col border-r border-[#cde0d5] shrink-0">
            <nav class="flex flex-col gap-1.5 py-6 px-4 w-full sticky top-20">
                <span class="text-[11px] font-bold text-[#3f5249] uppercase tracking-widest px-3 mb-2">Admin Menu</span>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.users.*') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">group</span>
                    <span>Kelola Users</span>
                </a>

                <a href="{{ route('admin.organizers.index') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.organizers.*') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
                    <span>Kelola Organizers</span>
                </a>

                <a href="{{ route('admin.events.index') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.events.*') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">landscape</span>
                    <span>Kelola Events</span>
                </a>

                <a href="{{ route('admin.registrations.index') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.registrations.*') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                    <span>Data Pendaftaran</span>
                </a>

                <a href="{{ route('admin.transactions.index') }}"
                   class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.transactions.*') ? 'bg-[#164a3a] text-white shadow-md' : 'text-[#3f5249] hover:bg-[#ebf5ef] hover:text-[#164a3a]' }}">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    <span>Data Transaksi</span>
                </a>
            </nav>

            <div class="mt-auto p-4 w-full border-t border-[#cde0d5]">
                <div class="flex items-center gap-3 rounded-xl p-3 bg-[#ebf5ef] border border-[#cde0d5]/70">
                    <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-sm shadow-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-bold text-xs text-[#10241c] truncate">{{ auth()->user()->name ?? 'Admin Root' }}</span>
                        <span class="text-[11px] text-[#3f5249] truncate">Administrator</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 w-full p-4 sm:p-6 lg:p-10 space-y-6 sm:space-y-8 relative">
            <!-- Mobile / Tablet Admin Quick Navigation -->
            <div class="lg:hidden flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Users</a>
                <a href="{{ route('admin.organizers.index') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.organizers.*') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Organizers</a>
                <a href="{{ route('admin.events.index') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.events.*') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Events</a>
                <a href="{{ route('admin.registrations.index') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.registrations.*') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Pendaftaran</a>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold px-3.5 py-2 rounded-xl whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.transactions.*') ? 'bg-[#164a3a] text-white shadow-sm' : 'bg-white border border-[#cde0d5] text-[#3f5249]' }}">Transaksi</a>
            </div>

            {{ $slot }}
        </div>
    </div>
</x-app-layout>
