<x-app-layout>
    <div class="py-6 sm:py-8 bg-[#f4f9f6] min-h-screen">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-12 space-y-6 sm:space-y-8">
            <!-- Shared Organizer Quick Navigation Menu -->
            <div class="flex items-center gap-2.5 bg-white p-2.5 sm:p-3 rounded-2xl shadow-sm border border-[#cde0d5] overflow-x-auto">
                <a href="{{ route('organizer.dashboard') }}"
                   class="text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 whitespace-nowrap shrink-0 transition-all {{ request()->routeIs('organizer.dashboard') ? 'bg-[#164a3a] text-white shadow-md' : 'bg-[#ebf5ef] hover:bg-[#d8ede2] text-[#10241c]' }}">
                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('organizer.events.index') }}"
                   class="text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 whitespace-nowrap shrink-0 transition-all {{ request()->routeIs('organizer.events.index') || request()->routeIs('organizer.events.edit') || request()->routeIs('organizer.events.participants') ? 'bg-[#164a3a] text-white shadow-md' : 'bg-[#ebf5ef] hover:bg-[#d8ede2] text-[#10241c]' }}">
                    <span class="material-symbols-outlined text-[18px]">event</span>
                    <span>Event Saya</span>
                </a>
                <a href="{{ route('organizer.events.create') }}"
                   class="text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 whitespace-nowrap shrink-0 transition-all {{ request()->routeIs('organizer.events.create') ? 'bg-[#003325] text-white shadow-md' : 'bg-[#059669] hover:bg-[#047857] text-white shadow-sm' }}">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    <span>Tambah Event Baru</span>
                </a>
                <a href="{{ route('organizer.officers.index') }}"
                   class="text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-2 whitespace-nowrap shrink-0 transition-all {{ request()->routeIs('organizer.officers.*') ? 'bg-[#164a3a] text-white shadow-md' : 'bg-[#ebf5ef] hover:bg-[#d8ede2] text-[#10241c]' }}">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                    <span>Petugas Check-in</span>
                </a>
            </div>

            {{ $slot }}
        </div>
    </div>
</x-app-layout>
