<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="flex items-center justify-between mb-5 px-1">
            <a href="{{ route('home') }}" class="font-black text-2xl text-[#164a3a] tracking-tight">TRAILHUB</a>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3f5249] hover:text-[#164a3a] bg-white px-3.5 py-2 rounded-full border border-[#cde0d5] shadow-xs transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Login</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-[#cde0d5] relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

            <div class="mb-6">
                <p class="text-xs font-bold text-[#164a3a] mb-1 uppercase tracking-widest">Reset Password</p>
                <h1 class="text-2xl font-black text-[#151c27] tracking-tight">Lupa Password?</h1>
                <p class="text-sm text-[#404944] mt-1.5 leading-relaxed">
                    Masukkan alamat email akun Anda, dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="email">Alamat Email</label>
                    <div class="relative group flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">mail</span>
                        <input id="email" class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] transition-all focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" type="email" name="email" value="{{ old('email') }}" placeholder="runner@trailhub.com" required autofocus />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <button type="submit" class="w-full h-[50px] bg-[#059669] hover:bg-[#047857] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span>Kirim Tautan Reset Password</span>
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
