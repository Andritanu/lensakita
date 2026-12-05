<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LensaKita - Sistem Penyewaan Kamera & Alat Fotografi')</title>

    <!-- Favicon (Camera Icon) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <!-- Tailwind CSS (Meraki UI compatible) -->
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col antialiased">

    <!-- Top Navigation Bar (Meraki UI Style) -->
    <nav class="bg-white border-b border-gray-100 shadow-xs sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Brand Logo & Main Nav Links -->
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-gray-900">Lensa<span class="text-blue-600">Kita</span></span>
                    </a>

                    @auth
                        <!-- Nav items per role -->
                        <div class="hidden md:flex items-center space-x-1 pl-4 border-l border-gray-100 text-xs font-medium">
                            @if(Auth::user()->role === 'Admin')
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-purple-50 text-purple-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.rentals.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.rentals.*') ? 'bg-purple-50 text-purple-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Persetujuan Sewa
                                </a>
                                <a href="{{ route('admin.equipments.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.equipments.*', 'admin.categories.*') ? 'bg-purple-50 text-purple-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Peralatan
                                </a>
                                <a href="{{ route('katalog.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('katalog.index') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Lihat Katalog
                                </a>
                            @elseif(Auth::user()->role === 'Owner')
                                <a href="{{ route('owner.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('owner.dashboard') ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Dashboard Pengawasan
                                </a>
                                <a href="{{ route('katalog.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('katalog.index') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Lihat Katalog
                                </a>
                            @elseif(Auth::user()->role === 'Pelanggan')
                                <a href="{{ route('katalog.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('katalog.index') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Katalog Alat
                                </a>
                                <a href="{{ route('pelanggan.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('pelanggan.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    Riwayat Sewa Saya
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>

                <!-- Right Nav Links / User profile -->
                <div class="flex items-center space-x-3">
                    @auth
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-semibold text-gray-900">
                                {{ Auth::user()->customer->nama ?? Auth::user()->namaPengguna }}
                            </span>
                            <span class="text-[11px] text-gray-500">
                                @if(Auth::user()->role === 'Pelanggan')
                                    Kode: {{ Auth::user()->namaPengguna }}
                                @else
                                    {{ Auth::user()->role }}
                                @endif
                            </span>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg text-gray-600 hover:text-red-600 hover:bg-red-50 border border-gray-200 transition-colors">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Notification Toasts / Alerts (Dismissable) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
        @if(session('success'))
            <div id="toast-success" class="mb-4 flex items-center justify-between p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs sm:text-sm shadow-xs transition-opacity duration-300">
                <div class="flex items-center space-x-2.5">
                    <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('toast-success').remove()" class="text-emerald-500 hover:text-emerald-800 p-1 rounded-lg hover:bg-emerald-100 transition" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div id="toast-error" class="mb-4 flex items-center justify-between p-3.5 bg-red-50 border border-red-200 rounded-xl text-red-800 text-xs sm:text-sm shadow-xs transition-opacity duration-300">
                <div class="flex items-center space-x-2.5">
                    <div class="w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('toast-error').remove()" class="text-red-500 hover:text-red-800 p-1 rounded-lg hover:bg-red-100 transition" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div id="toast-info" class="mb-4 flex items-center justify-between p-3.5 bg-blue-50 border border-blue-200 rounded-xl text-blue-800 text-xs sm:text-sm shadow-xs transition-opacity duration-300">
                <div class="flex items-center space-x-2.5">
                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="font-medium">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('toast-info').remove()" class="text-blue-500 hover:text-blue-800 p-1 rounded-lg hover:bg-blue-100 transition" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 space-y-2 sm:space-y-0">
            <div>
                &copy; {{ date('Y') }} <strong class="text-gray-700">LensaKita</strong>. Sistem Penyewaan Kamera dan Peralatan Fotografi.
            </div>
            <div class="flex items-center space-x-4">
                <span>Role: Pelanggan &bull; Admin &bull; Owner</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
