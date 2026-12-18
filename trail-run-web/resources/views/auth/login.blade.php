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
            <!-- Left Visual Brand Panel (Desktop) -->
            <div class="animate-fade-up hidden lg:flex lg:col-span-5 flex-col justify-between relative overflow-hidden rounded-3xl bg-[#003325] min-h-[580px] shadow-2xl p-9 text-white">
                <div class="absolute inset-0 z-0 bg-cover bg-center opacity-45" 
                     style="background-image: url('{{ asset('images/bromo.jpg') }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#002117] via-[#003325]/65 to-[#002117]/40 z-10"></div>

                <div class="relative z-20 flex flex-col h-full justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md border border-white/20 px-3 py-1 rounded-full text-[11px] font-bold text-[#b9eed7] uppercase tracking-widest mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#10b981]"></span>
                            Runner & Organizer Portal
                        </span>
                        <h2 class="text-3xl font-black mb-3 leading-tight">Selamat Datang Kembali di Jalur Lari.</h2>
                        <p class="text-sm text-white/80 leading-relaxed">
                            Masuk untuk mengelola pendaftaran event, mengakses E-Ticket QR, dan memantau jadwal lomba trail run favoritmu.
                        </p>
                    </div>

                    <div class="space-y-3 pt-6 border-t border-white/15">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#6ee7b7] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">confirmation_number</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Akses E-Ticket & Nomor BIB Instan</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#b9eed7] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">verified_user</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Pembayaran Terverifikasi Midtrans</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#9dd1bc] text-[18px] rounded-lg bg-white/10 p-2 backdrop-blur-sm">qr_code_scanner</span>
                            <span class="text-xs font-semibold text-white/90 tracking-wide">Check-in Cepat di Lokasi Lomba</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Login Form Card -->
            <div class="animate-fade-up animate-delay-100 lg:col-span-7 flex flex-col justify-center">
                <div class="w-full bg-white rounded-3xl p-5 sm:p-10 shadow-xl border border-[#cde0d5] relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

                    <div class="mb-7">
                        <p class="text-xs font-bold text-[#164a3a] mb-1 uppercase tracking-widest">Account Login</p>
                        <h1 class="text-2xl sm:text-3xl font-black text-[#151c27] tracking-tight">Masuk ke TRAILHUB</h1>
                        <p class="text-sm text-[#404944] mt-1">Gunakan email terdaftar atau masuk cepat dengan Google.</p>
                    </div>

                    <!-- Session Status & Error Alerts -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    @if(session('error'))
                        <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-red-600 text-[18px]">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Email Input -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="email">Alamat Email</label>
                            <div class="relative group flex items-center">
                                <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">mail</span>
                                <input class="w-full h-[50px] bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl pl-12 pr-4 text-[#151c27] text-sm focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="runner@trailhub.com" 
                                       type="email" 
                                       required 
                                       autofocus 
                                       autocomplete="username"/>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        <!-- Password Input -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-[#404944] uppercase tracking-wider" for="password">Password</label>
                            <div class="relative group flex items-center">
                                <span class="material-symbols-outlined absolute left-4 text-[#404944]/60 group-focus-within:text-[#164a3a] transition-colors text-[20px]">lock</span>
                                <input class="w-full h-[50px] bg-[#f9f9ff] border border-[#c0c9c3] rounded-xl pl-12 pr-12 text-[#151c27] text-sm focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" 
                                       id="password" 
                                       name="password" 
                                       placeholder="••••••••" 
                                       type="password" 
                                       required 
                                       autocomplete="current-password"/>
                                <button class="absolute right-3.5 text-[#404944]/60 hover:text-[#164a3a] transition-colors p-1 flex items-center justify-center cursor-pointer" onclick="togglePassword()" type="button" aria-label="Toggle password visibility">
                                    <span class="material-symbols-outlined text-[20px]" id="visibility-icon">visibility_off</span>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />

                            <div class="flex justify-between items-center pt-1.5">
                                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                    <input id="remember_me" type="checkbox" class="rounded border-[#c0c9c3] text-[#164a3a] shadow-xs focus:ring-[#164a3a]" name="remember">
                                    <span class="ms-2 text-xs font-semibold text-[#404944]">Ingat Saya</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="text-[#164a3a] font-bold text-xs hover:text-[#059669] transition-colors" href="{{ route('password.request') }}">
                                        Lupa Password?
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Action Area -->
                        <div class="space-y-4 pt-2">
                            <button class="w-full h-[52px] bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 active:translate-y-0 uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                <span>Login Sekarang</span>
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
                                <span>Masuk dengan Google</span>
                            </a>
                        </div>
                    </form>

                    <p class="text-sm text-[#3f5249] mt-7 text-center">
                        Belum punya akun?
                        <a class="text-[#164a3a] font-bold hover:text-[#059669] hover:underline transition-colors" href="{{ route('register') }}">Daftar Gratis</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const visibilityIcon = document.getElementById('visibility-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                visibilityIcon.textContent = 'visibility';
            } else {
                passwordInput.type = 'password';
                visibilityIcon.textContent = 'visibility_off';
            }
        }
    </script>
</x-guest-layout>
