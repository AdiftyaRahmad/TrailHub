<x-admin-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Manajemen Akun</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Kelola Users</h1>
        </div>
        <a href="{{ route('admin.users.create') }}" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-5 py-2.5 rounded-full shadow-sm hover:shadow-md text-xs inline-flex items-center gap-1.5 transition-all">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tambah User Baru</span>
        </a>
    </div>

    @if(session('success'))
        <div class="bg-[#d1fae5] border border-[#6ee7b7] text-[#065f46] px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-5">
        <!-- Search & Filter -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="flex-1 min-w-[200px] rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
            <select name="role" class="rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="organizer" {{ request('role') == 'organizer' ? 'selected' : '' }}>Organizer</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User (Peserta)</option>
                <option value="officer" {{ request('role') == 'officer' ? 'selected' : '' }}>Petugas</option>
            </select>
            <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-colors cursor-pointer">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                    <tr>
                        <th class="p-3 rounded-l-lg">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">No. HP</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 rounded-r-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @foreach($users as $user)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-bold text-[#10241c] whitespace-nowrap">{{ $user->name }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $user->email }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $user->no_hp ?? '-' }}</td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-[#d8ede2] text-[#164a3a]">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $user->status == 'active' ? 'bg-[#003325] text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-[#164a3a] hover:text-[#059669] font-bold text-xs hover:underline">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold text-xs hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-admin-layout>
