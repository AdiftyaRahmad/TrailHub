<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="flex items-center justify-between mb-5 px-1">
            <a href="{{ route('home') }}" class="font-black text-2xl text-[#164a3a] tracking-tight">TRAILHUB</a>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-[#cde0d5] relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

            <div class="mb-6">
                <p class="text-xs font-bold text-[#164a3a] mb-1 uppercase tracking-widest">Security</p>
                <h1 class="text-2xl font-black text-[#151c27] tracking-tight">Buat Password Baru</h1>
                <p class="text-sm text-[#404944] mt-1">Silakan masukkan password baru untuk akun TRAILHUB Anda.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="email">Alamat Email</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 text-[20px]">mail</span>
                        <input id="email" class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="password">Password Baru</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 text-[20px]">lock</span>
                        <input id="password" class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" type="password" name="password" required autocomplete="new-password" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="password_confirmation">Konfirmasi Password</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 text-[20px]">lock</span>
                        <input id="password_confirmation" class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" type="password" name="password_confirmation" required autocomplete="new-password" />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <button type="submit" class="w-full h-[50px] mt-2 bg-[#164a3a] hover:bg-[#003325] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer">
                    {{ __('Reset Password') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
