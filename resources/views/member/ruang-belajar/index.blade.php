@extends('layouts.public')

@section('title', 'Ruang Belajar Member')

@section('content')
    <!-- Header Banner -->
    <section class="bg-gemar-navy-950 text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">E-Learning Portal</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Ruang Belajar GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Akses bank soal, materi bimbingan inspiratif, dan video rekaman privat eksklusif untuk mengembangkan pemikiran kritis dan kapasitas kepemimpinan Anda.
            </p>
        </div>
    </section>

    <!-- Main Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h2 class="font-heading font-bold text-slate-800 text-lg sm:text-xl"><i class="fa-solid fa-layer-group text-gemar-gold-500 mr-2"></i> Kategori Pembelajaran</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Pilih kategori modul di bawah untuk memulai pembelajaran.</p>
                </div>
                <a href="{{ route('member.dashboard') }}" class="text-xs font-bold text-gemar-navy-900 hover:text-gemar-gold-600 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
                </a>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($categories as $cat)
                    @php
                        // Set specific icons for default categories
                        $iconClass = 'fa-book-open';
                        $colorClass = 'bg-blue-50 text-blue-600';
                        if (Str::slug($cat->name) === 'soal-latihan') {
                            $iconClass = 'fa-file-signature';
                            $colorClass = 'bg-emerald-50 text-emerald-600';
                        } elseif (Str::slug($cat->name) === 'konten-inspirasi') {
                            $iconClass = 'fa-lightbulb';
                            $colorClass = 'bg-amber-50 text-amber-600';
                        } elseif (Str::slug($cat->name) === 'video-rekaman') {
                            $iconClass = 'fa-circle-play';
                            $colorClass = 'bg-red-50 text-red-600';
                        }
                    @endphp

                    <div class="group bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-xs hover:shadow-md hover:border-gemar-gold-500 transition-all flex flex-col justify-between gap-6">
                        <div class="flex flex-col gap-4">
                            <!-- Category Icon -->
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $colorClass }} text-xl group-hover:scale-110 transition-transform">
                                <i class="fa-solid {{ $iconClass }}"></i>
                            </div>
                            
                            <div>
                                <h3 class="font-heading font-extrabold text-slate-800 text-lg group-hover:text-gemar-gold-600 transition-colors">{{ $cat->name }}</h3>
                                <p class="text-xs text-slate-400 mt-1 font-semibold">{{ $cat->contents_count }} Modul / Konten Aktif</p>
                            </div>
                        </div>

                        <a href="{{ route('ruang-belajar.category', $cat->slug) }}" class="w-full bg-gemar-navy-950 text-white font-bold py-3 rounded-xl text-center text-xs group-hover:bg-gemar-gold-500 group-hover:text-gemar-navy-950 transition-colors shadow-xs">
                            Buka Kategori <i class="fa-solid fa-chevron-right ml-1"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-slate-50 rounded-3xl border border-dashed border-slate-200 text-slate-400">
                        <i class="fa-solid fa-folder-open text-4xl mb-3 block text-slate-300"></i>
                        Belum ada kategori materi yang ditambahkan oleh admin.
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
