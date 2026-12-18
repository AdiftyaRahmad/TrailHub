<x-admin-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Manajemen Akun</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Edit User: {{ $user->name }}</h1>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 bg-white border border-[#cde0d5] text-[#164a3a] hover:bg-[#ebf5ef] px-4 py-2 rounded-full text-xs font-bold transition-colors">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="animate-fade-up bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-[#cde0d5] max-w-2xl">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Role</label>
                    <select name="role" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User (Peserta)</option>
                        <option value="organizer" {{ old('role', $user->role) == 'organizer' ? 'selected' : '' }}>Organizer</option>
                        <option value="officer" {{ old('role', $user->role) == 'officer' ? 'selected' : '' }}>Petugas Scanner</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Status</label>
                    <select name="status" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                        <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('status', $user->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Password Baru (Opsional)</label>
                <input type="password" name="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-sm transition-all cursor-pointer">
                Perbarui User
            </button>
        </form>
    </div>
</x-admin-layout>
