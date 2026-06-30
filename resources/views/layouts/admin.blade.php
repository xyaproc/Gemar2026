<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard - GEMAR Indonesia</title>
    
    <!-- Vite CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS x-cloak style to prevent flashing of uninitialized components -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    <!-- AlpineJS (fallback if not loaded by Vite) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @yield('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <!-- Mobile Header/Nav Bar -->
    <div class="lg:hidden bg-gemar-navy-950 text-white flex items-center justify-between px-6 py-4 shadow-md sticky top-0 z-40">
        <a href="/" class="flex items-center gap-2">
            <i class="fa-solid fa-graduation-cap text-2xl text-gemar-gold-500"></i>
            <span class="font-heading font-extrabold text-lg tracking-tight">GEMAR Admin</span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" class="text-white hover:text-gemar-gold-500 focus:outline-none">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Layout Wrapper -->
    <div class="min-h-screen flex">
        
        <!-- Sidebar Navigation Drawer (AlpineJS responsive) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="bg-gemar-navy-950 text-slate-300 w-64 flex-shrink-0 transition-transform duration-300 ease-in-out fixed inset-y-0 left-0 lg:static z-50 shadow-xl border-r border-gemar-navy-900 flex flex-col justify-between">
            
            <div>
                <!-- Brand Logo (Desktop only) -->
                <div class="hidden lg:flex items-center gap-3 px-6 py-6 border-b border-gemar-navy-900">
                    <div class="bg-gemar-navy-900 text-gemar-gold-500 p-2 rounded-xl">
                        <i class="fa-solid fa-gauge-high text-xl"></i>
                    </div>
                    <div>
                        <span class="font-heading font-extrabold text-base tracking-tight text-white block">GEMAR Admin</span>
                        <span class="text-[9px] uppercase font-bold tracking-widest text-gemar-gold-500 block">SaaS Dashboard</span>
                    </div>
                </div>

                <!-- Nav Menu Links -->
                <nav class="px-4 py-6 flex flex-col gap-1.5 overflow-y-auto max-h-[75vh]">
                    <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                        {{ Request::is('admin/dashboard') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                        <i class="fa-solid fa-chart-line text-base"></i> Dashboard
                    </a>
                    
                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Content Admin']))
                        <a href="/admin/programs" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/programs*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-heart-pulse text-base"></i> Kelola Program
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Event Admin']))
                        <a href="/admin/events" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/events*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-calendar-check text-base"></i> Kelola Event
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Content Admin']))
                        <a href="/admin/news" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/news*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-regular fa-newspaper text-base"></i> Kelola Berita
                        </a>
                        <a href="/admin/galleries" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/galleries*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-regular fa-image text-base"></i> Kelola Galeri
                        </a>
                        <a href="/admin/products" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/products*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-basket-shopping text-base"></i> Produk UMKM
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Donation Admin']))
                        <a href="/admin/donations" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/donations*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-hand-holding-heart text-base"></i> Kelola Donasi
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Content Admin', 'Event Admin']))
                        <a href="/admin/volunteers" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/volunteers*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-user-group text-base"></i> Relawan
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Content Admin']))
                        <a href="/admin/partners" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/partners*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-regular fa-handshake text-base"></i> Partner / Mitra
                        </a>
                        <a href="/admin/testimonials" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/testimonials*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-regular fa-comment-dots text-base"></i> Testimoni
                        </a>
                        <a href="/admin/banners" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/banners*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-sliders text-base"></i> Banner Hero
                        </a>
                    @endif

                    @if(auth()->user()->hasRole('Super Admin'))
                        <a href="/admin/members" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/members*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-users-viewfinder text-base"></i> Verifikasi Member
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Content Admin']))
                        <div class="px-4 py-1 text-[9px] font-bold uppercase tracking-widest text-slate-500">Ruang Belajar</div>
                        <a href="/admin/ruang-belajar/categories" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/ruang-belajar/categories*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-folder text-base"></i> Kategori Materi
                        </a>
                        <a href="/admin/ruang-belajar/contents" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/ruang-belajar/contents*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-graduation-cap text-base"></i> Kelola Konten
                        </a>
                    @endif

                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Event Admin']))
                        <div class="px-4 py-1 text-[9px] font-bold uppercase tracking-widest text-slate-500">Batch Learning</div>
                        <a href="/admin/batches" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/batches*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-list-check text-base"></i> Kelola Batch & Nilai
                        </a>
                    @endif

                    @if(auth()->user()->hasRole('Super Admin'))
                        <div class="px-4 py-1 text-[9px] font-bold uppercase tracking-widest text-slate-500">System Admin</div>
                        <a href="/admin/reports" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/reports*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-file-invoice-dollar text-base"></i> Laporan & Analytics
                        </a>
                        <a href="/admin/team-members" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/team-members*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-users-line text-base"></i> Kelola Pengurus
                        </a>
                        <a href="/admin/settings" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/settings*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-gears text-base"></i> Pengaturan Web
                        </a>
                        <a href="/admin/users" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors
                            {{ Request::is('admin/users*') ? 'bg-gemar-gold-500 text-gemar-navy-950 font-bold' : 'hover:bg-gemar-navy-900 hover:text-white' }}">
                            <i class="fa-solid fa-user-shield text-base"></i> User Management
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Profile Info Footer -->
            <div class="px-6 py-6 border-t border-gemar-navy-900 flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gemar-navy-900 flex items-center justify-center border border-gemar-navy-850 font-bold text-white uppercase">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div class="overflow-hidden">
                        <span class="font-bold text-sm text-white block truncate">{{ auth()->user()->name }}</span>
                        <span class="text-[10px] text-slate-400 block truncate uppercase tracking-wider font-extrabold">{{ auth()->user()->roles->pluck('name')->first() ?? 'Admin' }}</span>
                    </div>
                </div>
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 text-xs font-bold text-slate-400 hover:text-red-400 transition-colors">
                        <i class="fa-solid fa-power-off text-sm"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Overlay (mobile view) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="lg:hidden fixed inset-0 z-40 bg-black/50 backdrop-blur-xs"></div>

        <!-- Main Dashboard Viewport Content Area -->
        <div class="flex-grow flex flex-col min-w-0">
            <!-- Top Dashboard Header (Desktop only) -->
            <header class="hidden lg:flex items-center justify-between bg-white border-b border-slate-200 px-8 py-5">
                <h2 class="font-heading font-extrabold text-xl text-gemar-navy-950">@yield('page_title', 'Dashboard')</h2>
                <div class="flex items-center gap-6 text-sm">
                    <a href="/" target="_blank" class="text-slate-500 hover:text-gemar-navy-950 font-semibold transition-colors"><i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Lihat Website Publik</a>
                    <span class="text-slate-200">|</span>
                    <span class="text-slate-400 font-semibold"><i class="fa-regular fa-clock mr-1.5"></i> Tanggal: {{ date('d M Y') }}</span>
                </div>
            </header>

            <!-- Dashboard Content Scroll -->
            <main class="flex-grow p-6 sm:p-8 overflow-y-auto">
                <!-- Session Alerts -->
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-3 rounded-2xl flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-green-600 text-lg flex-shrink-0"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-3 rounded-2xl flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg flex-shrink-0"></i>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('admin_content')
            </main>
        </div>

    </div>

    @yield('scripts')
</body>
</html>
