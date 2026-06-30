<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'GEMAR Indonesia') - Generasi Emas Berkarya</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="@yield('meta_description', 'Website resmi Yayasan Generasi Emas Berkarya (GEMAR) - Bergerak Mempersiapkan Generasi Peduli Bonus Demografi')">
    <meta property="og:title" content="@yield('title', 'GEMAR Indonesia') - Generasi Emas Berkarya">
    <meta property="og:description" content="@yield('meta_description', 'Bergerak Mempersiapkan Generasi Peduli Bonus Demografi')">
    <meta property="og:type" content="website">
    
    <!-- Vite CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS (fallback if not loaded by Vite) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @yield('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-gemar-gold-500 selection:text-white">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Generasi Emas Berkarya');
        $sitePhone = \App\Models\Setting::get('phone', '+62 821-1234-5678');
        $siteEmail = \App\Models\Setting::get('email', 'info@generasiemasberkarya.org');
        $siteAddress = \App\Models\Setting::get('address', 'Jakarta, Indonesia');
        $igUrl = \App\Models\Setting::get('instagram_url', '#');
        $ytUrl = \App\Models\Setting::get('youtube_url', '#');
        $ttUrl = \App\Models\Setting::get('tiktok_url', '#');
        $bankName = \App\Models\Setting::get('bank_name', 'Bank Mega');
        $bankAccNum = \App\Models\Setting::get('bank_account_number', '01.069.0016.000057');
        $bankAccName = \App\Models\Setting::get('bank_account_name', 'Generasi Emas Berkarya');
    @endphp

    <!-- Top Info Bar -->
    <div class="bg-gemar-navy-950 text-slate-300 text-xs py-2 px-4 sm:px-6 lg:px-8 border-b border-gemar-navy-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span><i class="fa-solid fa-envelope text-gemar-gold-500 mr-2"></i>{{ $siteEmail }}</span>
                <span><i class="fa-solid fa-phone text-gemar-gold-500 mr-2"></i>{{ $sitePhone }}</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ $igUrl }}" target="_blank" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ $ytUrl }}" target="_blank" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-brands fa-youtube"></i></a>
                <a href="{{ $ttUrl }}" target="_blank" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-brands fa-tiktok"></i></a>
                <span class="text-gemar-navy-700">|</span>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-gemar-gold-500 transition-colors font-medium"><i class="fa-solid fa-gauge-high mr-1"></i> Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gemar-gold-500 transition-colors font-medium"><i class="fa-solid fa-right-to-bracket mr-1"></i> Login Admin</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header x-data="{ mobileMenuOpen: false, scrolled: false }"
            @scroll.window="scrolled = (window.pageYOffset > 50) ? true : false"
            :class="scrolled ? 'bg-white shadow-md py-3' : 'bg-white/95 py-5'"
            class="sticky top-0 z-50 transition-all duration-300 ease-in-out border-b border-slate-100">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <div class="bg-gemar-navy-950 text-gemar-gold-500 p-2.5 rounded-xl transition-all duration-300 group-hover:bg-gemar-gold-500 group-hover:text-gemar-navy-950 shadow-md">
                    <i class="fa-solid fa-graduation-cap text-2xl"></i>
                </div>
                <div>
                    <span class="font-heading font-extrabold text-xl tracking-tight text-gemar-navy-900 block group-hover:text-gemar-gold-600 transition-colors">GEMAR</span>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400 block -mt-1">Indonesia</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="/" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('/') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Beranda</a>
                <a href="/about" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('about') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Tentang Kami</a>
                <a href="/programs" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('programs*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Program</a>
                <a href="/events" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('events*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Event</a>
                <a href="/news" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('news*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Berita</a>
                <a href="/gallery" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('gallery*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Galeri</a>
                <a href="/umkm" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('umkm*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Pasar UMKM</a>
                <a href="/contact" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('contact*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Kontak</a>
                @if(auth()->check() && (auth()->user()->hasAnyRole(['Super Admin', 'Content Admin', 'Event Admin', 'Donation Admin']) || (auth()->user()->member && auth()->user()->member->status === 'approved')))
                    <a href="/ruang-belajar" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('ruang-belajar*') ? 'text-gemar-gold-600 bg-slate-55' : 'text-slate-700 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Ruang Belajar</a>
                    <a href="/batches" class="px-3 py-2 rounded-lg text-sm font-semibold tracking-wide {{ Request::is('batches*') || Request::is('member/my-batches*') ? 'text-gemar-gold-600 bg-slate-55' : 'text-slate-700 hover:text-gemar-navy-900 hover:bg-slate-50' }} transition-all">Batch Learning</a>
                @endif
            </div>

            <!-- CTA Buttons (Donate / Volunteer) -->
            <div class="hidden lg:flex items-center gap-3">
                <a href="/register-volunteer" class="border border-gemar-navy-800 text-gemar-navy-900 px-4 py-2 rounded-xl text-sm font-bold tracking-wide hover:bg-slate-50 transition-all">Menjadi Relawan</a>
                <a href="/campaigns" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 px-5 py-2 rounded-xl text-sm font-bold tracking-wide shadow-md shadow-gemar-gold-500/20 hover:shadow-lg transition-all"><i class="fa-solid fa-heart mr-1.5"></i> Donasi</a>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="lg:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 hover:text-gemar-navy-950 focus:outline-none p-2 rounded-lg hover:bg-slate-50 transition-colors">
                    <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-2xl' : 'fa-bars text-2xl'"></i>
                </button>
            </div>
        </nav>

        <!-- Mobile Navigation Drawer -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="lg:hidden bg-white border-t border-slate-100 py-4 px-6 shadow-inner">
            <div class="flex flex-col gap-2">
                <a href="/" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('/') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Beranda</a>
                <a href="/about" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('about') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Tentang Kami</a>
                <a href="/programs" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('programs*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Program</a>
                <a href="/events" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('events*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Event</a>
                <a href="/news" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('news*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Berita</a>
                <a href="/gallery" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('gallery*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Galeri</a>
                <a href="/umkm" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('umkm*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Pasar UMKM</a>
                <a href="/contact" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('contact*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-600 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Kontak</a>
                @if(auth()->check() && (auth()->user()->hasAnyRole(['Super Admin', 'Content Admin', 'Event Admin', 'Donation Admin']) || (auth()->user()->member && auth()->user()->member->status === 'approved')))
                    <a href="/ruang-belajar" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('ruang-belajar*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-650 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Ruang Belajar</a>
                    <a href="/batches" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ Request::is('batches*') || Request::is('member/my-batches*') ? 'text-gemar-gold-600 bg-slate-50' : 'text-slate-650 hover:text-gemar-navy-900 hover:bg-slate-50' }}">Batch Learning</a>
                @endif
                
                <div class="h-px bg-slate-100 my-2"></div>
                
                <!-- CTA buttons inside mobile drawer -->
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="/register-volunteer" @click="mobileMenuOpen = false" class="border border-gemar-navy-800 text-gemar-navy-900 px-4 py-3 rounded-xl text-center text-sm font-bold tracking-wide hover:bg-slate-50 transition-all">Relawan</a>
                    <a href="/campaigns" @click="mobileMenuOpen = false" class="bg-gemar-gold-500 text-gemar-navy-950 px-4 py-3 rounded-xl text-center text-sm font-bold tracking-wide hover:bg-gemar-gold-600 transition-all shadow-md"><i class="fa-solid fa-heart mr-1.5"></i> Donasi</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Area -->
    <footer class="bg-gemar-navy-950 text-slate-300 font-sans border-t border-gemar-navy-900">
        <!-- Main Footer Links Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Brand Section -->
            <div class="flex flex-col gap-5">
                <a href="/" class="flex items-center gap-2 group self-start">
                    <div class="bg-gemar-navy-900 text-gemar-gold-500 p-2.5 rounded-xl border border-gemar-navy-800">
                        <i class="fa-solid fa-graduation-cap text-2xl"></i>
                    </div>
                    <div>
                        <span class="font-heading font-extrabold text-xl tracking-tight text-white block">GEMAR</span>
                        <span class="text-[10px] uppercase font-bold tracking-widest text-gemar-gold-500 block -mt-1">Indonesia</span>
                    </div>
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    {{ $siteName }} adalah yayasan sosial kepemudaan yang bergerak mempersiapkan pemuda Indonesia agar produktif, berkarakter unggul, dan siap menghadapi puncak bonus demografi.
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ $igUrl }}" target="_blank" class="w-10 h-10 rounded-xl bg-gemar-navy-900 border border-gemar-navy-850 hover:border-gemar-gold-500 hover:text-gemar-gold-500 flex items-center justify-center transition-all"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{ $ytUrl }}" target="_blank" class="w-10 h-10 rounded-xl bg-gemar-navy-900 border border-gemar-navy-850 hover:border-gemar-gold-500 hover:text-gemar-gold-500 flex items-center justify-center transition-all"><i class="fa-brands fa-youtube"></i></a>
                    <a href="{{ $ttUrl }}" target="_blank" class="w-10 h-10 rounded-xl bg-gemar-navy-900 border border-gemar-navy-850 hover:border-gemar-gold-500 hover:text-gemar-gold-500 flex items-center justify-center transition-all"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="flex flex-col gap-5">
                <h3 class="font-heading font-bold text-white text-base tracking-wider uppercase border-b border-gemar-navy-800 pb-3">Navigasi Cepat</h3>
                <ul class="flex flex-col gap-2.5 text-sm">
                    <li><a href="/" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Beranda</a></li>
                    <li><a href="/about" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Tentang Kami</a></li>
                    <li><a href="/programs" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Program Kami</a></li>
                    <li><a href="/events" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Event Agenda</a></li>
                    <li><a href="/news" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Berita & Artikel</a></li>
                    <li><a href="/umkm" class="hover:text-gemar-gold-500 transition-colors"><i class="fa-solid fa-chevron-right text-xs mr-2 text-gemar-gold-500"></i>Pasar Rakyat UMKM</a></li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="flex flex-col gap-5">
                <h3 class="font-heading font-bold text-white text-base tracking-wider uppercase border-b border-gemar-navy-800 pb-3">Hubungi Kami</h3>
                <ul class="flex flex-col gap-3.5 text-sm text-slate-400">
                    <li class="flex gap-3">
                        <i class="fa-solid fa-location-dot text-gemar-gold-500 mt-1 flex-shrink-0"></i>
                        <span>{{ $siteAddress }}</span>
                    </li>
                    <li class="flex gap-3">
                        <i class="fa-solid fa-phone text-gemar-gold-500 flex-shrink-0 mt-0.5"></i>
                        <span>{{ $sitePhone }}</span>
                    </li>
                    <li class="flex gap-3">
                        <i class="fa-solid fa-envelope text-gemar-gold-500 flex-shrink-0 mt-0.5"></i>
                        <span>{{ $siteEmail }}</span>
                    </li>
                </ul>
            </div>

            <!-- Official Bank Information -->
            <div class="flex flex-col gap-5">
                <h3 class="font-heading font-bold text-white text-base tracking-wider uppercase border-b border-gemar-navy-800 pb-3">Rekening Donasi Resmi</h3>
                <div class="bg-gemar-navy-900 border border-gemar-navy-850 p-4 rounded-2xl flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase font-extrabold tracking-wider text-gemar-gold-500">{{ $bankName }}</span>
                        <i class="fa-solid fa-money-check-dollar text-xl text-slate-400"></i>
                    </div>
                    <div class="text-lg font-mono font-bold text-white select-all">
                        {{ $bankAccNum }}
                    </div>
                    <div class="text-xs text-slate-400 leading-snug">
                        a.n. <strong class="text-slate-200">{{ $bankAccName }}</strong>
                    </div>
                    <a href="/campaigns" class="text-center bg-gemar-navy-850 hover:bg-gemar-gold-500 hover:text-gemar-navy-950 border border-gemar-navy-800 text-xs text-white font-bold py-2 rounded-xl transition-all"><i class="fa-solid fa-hand-holding-heart mr-1.5"></i> Konfirmasi Donasi</a>
                </div>
            </div>
        </div>

        <!-- Copyright Line -->
        <div class="bg-gemar-navy-950/80 border-t border-gemar-navy-900 py-6 px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Hak Cipta Dilindungi Undang-Undang.</p>
            <p class="mt-1">Didesain dengan <i class="fa-solid fa-heart text-red-500"></i> untuk Indonesia Emas.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
