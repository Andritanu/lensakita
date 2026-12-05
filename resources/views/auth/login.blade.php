<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk ke Sistem - LensaKita</title>

    <!-- Favicon (Camera Icon) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <!-- Tailwind CSS (Meraki UI & iOS Inspired) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-[#F2F2F7] text-gray-900 antialiased h-screen overflow-y-auto lg:overflow-hidden flex items-center justify-center p-2 sm:p-3 lg:p-4 xl:p-6">

    <!-- iOS Island Container (Fit Viewport, No-Scroll at 100% Zoom) -->
    <div class="w-full max-w-7xl 2xl:max-w-[1560px] h-full max-h-full lg:h-[calc(100vh-2rem)] xl:h-[calc(100vh-3rem)] bg-white rounded-[28px] sm:rounded-[36px] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.07)] border border-gray-200/60 overflow-hidden flex flex-col lg:flex-row">

        <!-- ================= BAGIAN KIRI: AREA GAMBAR (iOS Floating Island) ================= -->
        <div class="hidden lg:flex lg:w-[54%] xl:w-[58%] h-[calc(100%-1.5rem)] my-auto relative bg-cover bg-center flex-col justify-between p-8 xl:p-10 text-white m-3 rounded-[24px] xl:rounded-[28px] overflow-hidden shadow-sm"
             style="background-image: url('https://images.unsplash.com/photo-1502982720700-bfff97f2ecac?auto=format&fit=crop&w=1920&q=80');">

            <!-- Dark Overlay Tipis ala Cinematic -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/30"></div>

            <!-- Top: Glassmorphism Pill Logo -->
            <div class="relative z-10">
                <a href="{{ url('/') }}" class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-xl border border-white/20 shadow-sm transition hover:bg-white/25">
                    <div class="w-7 h-7 rounded-full bg-blue-500 flex items-center justify-center text-white shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold tracking-tight text-white">Lensa<span class="text-blue-300">Kita</span></span>
                </a>
            </div>

            <!-- Bottom: iOS-style Frosted Glass Widget Card -->
            <div class="relative z-10 space-y-3 max-w-xl">
                <div class="p-6 xl:p-7 rounded-[24px] bg-white/15 backdrop-blur-2xl border border-white/20 shadow-2xl space-y-2.5">
                    <span class="inline-block px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md rounded-full text-blue-200">
                        Persewaan Kamera Masa Kini
                    </span>
                    <h2 class="text-2xl xl:text-3xl font-extrabold text-white leading-tight drop-shadow-sm">
                        Abadikan Karya Terbaik dengan Peralatan Standar Industri.
                    </h2>
                    <p class="text-gray-200 text-xs xl:text-sm leading-relaxed line-clamp-2">
                        Pilihan bodi kamera mirrorless, lensa prime & zoom profesional, lighting studio, dan perlengkapan audio terdepan dengan pemesanan cepat dan transparan.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1 text-[11px] font-medium text-white/95">
                        <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 flex items-center">
                            <svg class="w-3 h-3 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            100% Terawat
                        </span>
                        <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 flex items-center">
                            <svg class="w-3 h-3 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Sensor Bersih
                        </span>
                        <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 flex items-center">
                            <svg class="w-3 h-3 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Siap Pakai
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= BAGIAN KANAN: AREA FORM (Pas Layar & Tanpa Scroll) ================= -->
        <div class="w-full lg:w-[46%] xl:w-[42%] h-full flex items-center justify-center p-6 sm:p-8 lg:p-8 xl:p-10 bg-white overflow-y-auto">
            <div class="w-full max-w-[420px] space-y-4 xl:space-y-5 my-auto">

                <!-- Mobile Brand Header (Tampil hanya di layar HP/Tablet) -->
                <div class="lg:hidden text-center mb-2">
                    <a href="{{ url('/') }}" class="inline-flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-gray-900">Lensa<span class="text-blue-600">Kita</span></span>
                    </a>
                </div>

                <!-- Form Header -->
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Masuk Akun</h1>
                    <p class="text-xs text-gray-500 mt-1">Pilih peran Anda dan masukkan kredensial untuk melanjutkan.</p>
                </div>

                <!-- Session Flash Messages -->
                @if(session('success'))
                    <div class="p-3 bg-emerald-50 border border-emerald-200/80 rounded-xl text-emerald-800 text-xs flex items-center">
                        <svg class="w-4 h-4 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-3 bg-red-50 border border-red-200/80 rounded-xl text-red-800 text-xs flex items-center">
                        <svg class="w-4 h-4 mr-2 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Dynamic Role Tab Selector (iOS Segmented Control Style) -->
                <div class="grid grid-cols-2 gap-1 p-1 bg-gray-100/90 rounded-xl border border-gray-200/50">
                    <button type="button"
                            id="tab-pelanggan"
                            onclick="switchTab('pelanggan')"
                            class="flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 bg-white text-gray-900 shadow-sm">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Pelanggan
                    </button>
                    <button type="button"
                            id="tab-admin"
                            onclick="switchTab('admin_owner')"
                            class="flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 text-gray-500 hover:text-gray-900">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Admin / Owner
                    </button>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login.post') }}" method="POST" id="loginForm" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="login_type" id="login_type" value="{{ old('login_type', 'pelanggan') }}">

                    <!-- ================= SECTION PELANGGAN ================= -->
                    <div id="section-pelanggan" class="{{ old('login_type', 'pelanggan') === 'pelanggan' ? 'block' : 'hidden' }} space-y-3">
                        <div>
                            <label for="kodeAkses" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Kode Akses Pelanggan
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                </div>
                                <input type="text"
                                       name="kodeAkses"
                                       id="kodeAkses"
                                       value="{{ old('kodeAkses') }}"
                                       placeholder="Contoh: LK-DEMO01"
                                       autocomplete="off"
                                       class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('kodeAkses') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm font-medium tracking-wide focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                            </div>
                            @error('kodeAkses')
                                <p class="mt-1 text-xs text-red-600 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            <p class="mt-1.5 text-[11px] text-gray-500 flex items-start">
                                <svg class="w-3.5 h-3.5 mr-1 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700 hover:underline">Daftar Akun Pelanggan di sini</a></span>
                            </p>
                        </div>
                    </div>

                    <!-- ================= SECTION ADMIN / OWNER ================= -->
                    <div id="section-admin" class="{{ old('login_type') === 'admin_owner' ? 'block' : 'hidden' }} space-y-3">
                        <div>
                            <label for="namaPengguna" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Username / Nama Pengguna
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <input type="text"
                                       name="namaPengguna"
                                       id="namaPengguna"
                                       value="{{ old('namaPengguna') }}"
                                       placeholder="Username Admin / Owner"
                                       autocomplete="username"
                                       class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('namaPengguna') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                            </div>
                            @error('namaPengguna')
                                <p class="mt-1 text-xs text-red-600 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       placeholder="••••••••"
                                       autocomplete="current-password"
                                       class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('password') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-600 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-3.5 h-3.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 font-medium">Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Submit Button (iOS Style Accent) -->
                    <div class="pt-1">
                        <button type="submit"
                                id="submitBtn"
                                class="w-full flex justify-center items-center py-3 px-4 rounded-xl shadow-md shadow-blue-500/25 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition duration-150">
                            <span id="btnText">Masuk dengan Kode Akses</span>
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Register CTA for Pelanggan -->
                <div id="register-cta" class="text-center pt-2 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Belum punya akun pelanggan?
                        <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700 hover:underline">
                            Daftar Sekarang &rarr;
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- Toggle Tab Logic -->
    <script>
        function switchTab(type) {
            const tabPelanggan = document.getElementById('tab-pelanggan');
            const tabAdmin = document.getElementById('tab-admin');
            const secPelanggan = document.getElementById('section-pelanggan');
            const secAdmin = document.getElementById('section-admin');
            const loginTypeInput = document.getElementById('login_type');
            const btnText = document.getElementById('btnText');
            const registerCta = document.getElementById('register-cta');

            if (!loginTypeInput) return;
            loginTypeInput.value = type;

            if (type === 'pelanggan') {
                tabPelanggan.className = "flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 bg-white text-gray-900 shadow-sm";
                tabAdmin.className = "flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 text-gray-500 hover:text-gray-900";
                secPelanggan.classList.remove('hidden');
                secAdmin.classList.add('hidden');
                btnText.innerText = "Masuk dengan Kode Akses";
                if (registerCta) registerCta.classList.remove('hidden');
            } else {
                tabAdmin.className = "flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 bg-white text-gray-900 shadow-sm";
                tabPelanggan.className = "flex items-center justify-center py-2 px-3 text-xs font-semibold rounded-lg transition-all duration-200 text-gray-500 hover:text-gray-900";
                secAdmin.classList.remove('hidden');
                secPelanggan.classList.add('hidden');
                btnText.innerText = "Masuk sebagai Admin / Owner";
                if (registerCta) registerCta.classList.add('hidden');
            }
        }

        // Auto-select tab if validation failed on specific inputs
        document.addEventListener('DOMContentLoaded', function () {
            const initialType = document.getElementById('login_type') ? document.getElementById('login_type').value : 'pelanggan';
            switchTab(initialType);
        });
    </script>
</body>
</html>
