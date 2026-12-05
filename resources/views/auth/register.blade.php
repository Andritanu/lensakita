<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Pelanggan - LensaKita</title>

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
<body class="bg-[#F2F2F7] text-gray-900 antialiased min-h-screen lg:h-screen lg:overflow-hidden flex items-center justify-center p-2 sm:p-3 lg:p-4 xl:p-6">

    <!-- iOS Island Container (Fit Viewport, Minimalist Split Screen) -->
    <div class="w-full max-w-7xl 2xl:max-w-[1560px] h-full max-h-full lg:h-[calc(100vh-2rem)] xl:h-[calc(100vh-3rem)] bg-white rounded-[28px] sm:rounded-[36px] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.07)] border border-gray-200/60 overflow-hidden flex flex-col lg:flex-row">

        <!-- ================= LEFT SIDE: Cinematic Visual ================= -->
        <div class="relative hidden lg:flex lg:w-7/12 xl:w-7/12 flex-col justify-between p-8 xl:p-12 overflow-hidden bg-gray-950">
            <!-- Background Image with Ambient Shadow -->
            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1920&q=80"
                 alt="Professional Camera Gear"
                 class="absolute inset-0 w-full h-full object-cover object-center transform scale-105 select-none pointer-events-none filter brightness-90">

            <!-- Deep Radial Vignette & Gradient Overlays -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/30"></div>
            <div class="absolute inset-0 bg-radial from-transparent via-black/20 to-black/70"></div>

            <!-- Top Header on Image: Brand Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('login') }}" class="inline-flex items-center space-x-2.5 px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 text-white shadow-xl hover:bg-white/15 transition">
                    <div class="w-7 h-7 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold tracking-tight text-white drop-shadow-xs">LensaKita</span>
                </a>
            </div>

            <!-- Bottom Floating Glass Card (iOS Inset Style) -->
            <div class="relative z-10 p-6 xl:p-8 rounded-[28px] bg-white/[0.08] backdrop-blur-xl border border-white/15 shadow-2xl text-white max-w-lg">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/30 border border-blue-400/40 text-blue-200 mb-3">
                    Registrasi Mandiri Pelanggan
                </div>
                <h2 class="text-xl xl:text-2xl font-extrabold tracking-tight leading-snug">
                    Sewa Kamera & Lensa Impian dalam Hitungan Menit.
                </h2>
                <p class="mt-2 text-xs xl:text-sm text-gray-200/90 leading-relaxed font-light">
                    Daftar akun sekarang secara mandiri untuk melihat ketersediaan stok kalender, memesan bodi kamera & perlengkapan audio, serta melacak riwayat transaksi Anda.
                </p>
                <div class="mt-4 pt-4 border-t border-white/10 flex items-center space-x-4 text-[11px] text-gray-300">
                    <div class="flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Tanpa Antrean
                    </div>
                    <div class="flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Kode Akses Instan
                    </div>
                    <div class="flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Langsung Bisa Sewa
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT SIDE: Registration Form ================= -->
        <div class="w-full lg:w-5/12 xl:w-5/12 flex-1 bg-white flex flex-col justify-center px-6 sm:px-10 lg:px-10 xl:px-14 py-8 lg:py-6 overflow-y-auto">
            <div class="w-full max-w-[420px] mx-auto space-y-5">

                <!-- Mobile Logo Header -->
                <div class="lg:hidden flex items-center justify-between pb-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-gray-900">Lensa<span class="text-blue-600">Kita</span></span>
                    </div>
                </div>

                <!-- Title & Subtitle -->
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">Daftar Akun Pelanggan</h1>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Lengkapi identitas untuk mendapatkan Kode Akses pemesanan kamera.</p>
                </div>

                <!-- Registration Form -->
                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap Sesuai KTP <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="nama"
                                   id="nama"
                                   value="{{ old('nama') }}"
                                   required
                                   placeholder="Contoh: Budi Pratama"
                                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('nama') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm font-medium focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                        </div>
                        @error('nama')
                            <p class="mt-1 text-xs text-red-600 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Nomor Induk Kependudukan (NIK) -->
                    <div>
                        <label for="nik" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                            Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="nik"
                                   id="nik"
                                   value="{{ old('nik') }}"
                                   required
                                   maxlength="16"
                                   placeholder="16 digit nomor NIK KTP Anda"
                                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('nik') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm font-mono tracking-wider focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                        </div>
                        @error('nik')
                            <p class="mt-1 text-xs text-red-600 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-[11px] text-gray-400">NIK diperlukan untuk verifikasi identitas fisik saat serah terima alat.</p>
                    </div>

                    <!-- Kode Akses Kustom (Opsional) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="custom_kode" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Kode Akses Login (Opsional)
                            </label>
                            <span class="text-[10px] text-gray-400">Boleh dikosongkan</span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="custom_kode"
                                   id="custom_kode"
                                   value="{{ old('custom_kode') }}"
                                   placeholder="Contoh: LK-BUDI (atau kosongkan)"
                                   autocomplete="off"
                                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border @error('custom_kode') border-red-300 ring-2 ring-red-100 @else border-gray-200/80 @enderror rounded-xl text-xs sm:text-sm font-medium tracking-wide focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                        </div>
                        @error('custom_kode')
                            <p class="mt-1 text-xs text-red-600 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-[11px] text-gray-400">Jika dikosongkan, sistem otomatis membuatkan kode akses acak untuk Anda.</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full flex justify-center items-center py-3 px-4 rounded-xl shadow-md shadow-blue-500/25 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition duration-150">
                            <span>Daftar & Masuk ke Katalog</span>
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Back to Login Link -->
                <div class="text-center pt-2 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Sudah memiliki Kode Akses?
                        <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700 hover:underline">
                            Masuk ke Akun di sini
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
