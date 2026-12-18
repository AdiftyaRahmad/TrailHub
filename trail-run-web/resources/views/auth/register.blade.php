<x-guest-layout>
    <div class="w-full max-w-5xl mx-auto">
        <!-- Top Back Navigation -->
        <div class="flex items-center justify-between mb-5 px-1">
            <a href="{{ route('home') }}" class="font-black text-2xl text-[#164a3a] tracking-tight hover:text-[#059669] transition-colors">
                TRAILHUB
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3f5249] hover:text-[#164a3a] bg-white px-3.5 py-2 rounded-full border border-[#cde0d5] shadow-xs transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Hero / Brand Section (Desktop) -->
            <div class="animate-fade-up hidden lg:flex lg:col-span-5 flex-col justify-between relative overflow-hidden rounded-3xl bg-[#003325] min-h-[600px] shadow-2xl p-9 text-white">
                <div class="absolute inset-0 z-0 bg-cover bg-center opacity-45" 
                     style="background-image: url('{{ asset('images/gunung3.jpg') }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#002117] via-[#003325]/60 to-[#002117]/40 z-10"></div>

                <div class="relative z-20 flex flex-col h-full justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md border border-white/20 px-3 py-1 rounded-full text-[11px] font-bold text-[#b9eed7] uppercase tracking-widest mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#10b981]"></span>
                            Join The Community
                        </span>
                        <h2 class="text-3xl font-black mb-3 leading-tight">Elevate Your Run.</h2>
                        <p class="text-sm text-white/80 leading-relaxed">
                            Bergabunglah dengan komunitas pelari lintas alam Indonesia. Temukan rute terbaik, daftar race resmi, dan simpan pencapaianmu.
                        </p>
                    </div>

                    <div class="space-y-3 pt-6 border-t border-white/15">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#6ee7b7] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">verified</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Komunitas Trail Run Resmi</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#b9eed7] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">map</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Event Eksklusif di Nusantara</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#9dd1bc] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">analytics</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Riwayat Race & Total Jarak</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form Section -->
            <div class="animate-fade-up animate-delay-100 lg:col-span-7 flex flex-col justify-center">
                <div class="w-full bg-white rounded-3xl p-5 sm:p-10 shadow-xl border border-[#cde0d5] relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

                    <div class="mb-7">
                        <p class="text-xs font-bold text-[#164a3a] mb-1 uppercase tracking-widest">Create Account</p>
                        <h1 class="text-2xl sm:text-3xl font-black text-[#151c27] tracking-tight">Buat Akun TRAILHUB</h1>
                        <p class="text-sm text-[#404944] mt-1">Lengkapi data dirimu untuk mulai mendaftar event trail run.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- Name Input -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="name">Nama Lengkap</label>
                            <div class="relative group flex items-center">
                                <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">person</span>
                                <input class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] transition-all focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" 
                                       id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus autocomplete="name" type="text"/>
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-1" />
                        </div>

                        <!-- Email Input -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="email">Alamat Email</label>
                            <div class="relative group flex items-center">
                                <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">mail</span>
                                <input class="w-full h-[50px] pl-12 pr-4 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] transition-all focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" 
                                       id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required autocomplete="username" type="email"/>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        <!-- Password Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Password Input -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="password">Password</label>
                                <div class="relative group flex items-center">
                                    <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">lock</span>
                                    <input class="w-full h-[50px] pl-12 pr-11 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] transition-all focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" 
                                           id="password" name="password" minlength="8" placeholder="••••••••" required autocomplete="new-password" type="password"/>
                                    <button class="toggle-password absolute right-3 text-[#404944]/60 hover:text-[#164a3a] transition-colors focus:outline-none flex items-center justify-center cursor-pointer" type="button" aria-label="Toggle password visibility">
                                        <span class="material-symbols-outlined text-[20px]">visibility_off</span>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>

                            <!-- Confirm Password Input -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="password_confirmation">Konfirmasi Password</label>
                                <div class="relative group flex items-center">
                                    <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">lock</span>
                                    <input class="w-full h-[50px] pl-12 pr-11 bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl outline-none text-sm text-[#151c27] transition-all focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" 
                                           id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" type="password"/>
                                    <button class="toggle-password absolute right-3 text-[#404944]/60 hover:text-[#164a3a] transition-colors focus:outline-none flex items-center justify-center cursor-pointer" type="button" aria-label="Toggle confirm password visibility">
                                        <span class="material-symbols-outlined text-[20px]">visibility_off</span>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="space-y-4 pt-2">
                            <button class="w-full h-[52px] bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm rounded-xl uppercase tracking-wider shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                <span>Buat Akun Sekarang</span>
                                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                            </button>

                            <div class="relative py-1 flex items-center justify-center">
                                <div class="border-t border-gray-200 w-full"></div>
                                <span class="bg-white px-3 text-[11px] text-gray-500 uppercase tracking-wider font-bold">Atau</span>
                            </div>

                            <a href="{{ route('auth.google') }}" class="w-full h-[50px] bg-white hover:bg-[#f0f3ff]/60 text-[#151c27] font-semibold text-sm rounded-xl border border-[#c0c9c3] shadow-xs transition-all flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                                <span>Daftar dengan Google</span>
                            </a>
                        </div>
                    </form>

                    <p class="text-sm text-[#3f5249] mt-6 text-center">
                        Sudah punya akun? 
                        <a class="text-[#164a3a] font-bold hover:text-[#059669] hover:underline transition-colors" href="{{ route('login') }}">Masuk Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const togglePasswordBtns = document.querySelectorAll('.toggle-password');
            togglePasswordBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    const icon = this.querySelector('.material-symbols-outlined');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.textContent = 'visibility';
                    } else {
                        input.type = 'password';
                        icon.textContent = 'visibility_off';
                    }
                });
            });
        });
    </script>
</x-guest-layout>
