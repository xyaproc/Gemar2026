@extends('layouts.public')

@section('title', $category->name . ' - Ruang Belajar')

@section('content')
    <!-- Header Banner -->
    <section class="bg-gemar-navy-950 text-white py-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div>
                <span class="text-gemar-gold-500 text-xs uppercase font-extrabold tracking-widest font-heading">Kategori Pembelajaran</span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">{{ $category->name }}</h1>
            </div>
            <a href="{{ route('ruang-belajar.index') }}" class="bg-gemar-navy-900 border border-gemar-navy-800 text-white hover:text-gemar-gold-500 font-bold px-4 py-2.5 rounded-xl text-xs transition-all">
                <i class="fa-solid fa-chevron-left mr-1"></i> Kategori Lain
            </a>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
            
            @if($contents->count() > 0)
                <!-- Contents Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($contents as $item)
                        @php
                            // Dynamic Icon and Color for item types
                            $typeIcon = 'fa-file-lines';
                            $typeBadge = 'bg-blue-50 text-blue-700';
                            $typeName = 'Artikel';

                            if ($item->content_type === 'soal') {
                                $typeIcon = 'fa-file-signature';
                                $typeBadge = 'bg-emerald-50 text-emerald-700';
                                $typeName = 'Soal Latihan';
                            } elseif ($item->content_type === 'video') {
                                $typeIcon = 'fa-circle-play';
                                $typeBadge = 'bg-red-50 text-red-700';
                                $typeName = 'Video';
                            } elseif ($item->content_type === 'inspirasi') {
                                $typeIcon = 'fa-lightbulb';
                                $typeBadge = 'bg-amber-50 text-amber-700';
                                $typeName = 'Inspirasi';
                            }
                        @endphp

                        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs hover:shadow-md transition-all flex flex-col justify-between items-start gap-4">
                            <div class="flex flex-col gap-3 w-full">
                                <div class="flex justify-between items-center w-full">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $typeBadge }}">
                                        <i class="fa-solid {{ $typeIcon }} text-[10px]"></i> {{ $typeName }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold"><i class="fa-regular fa-calendar mr-1"></i> {{ $item->created_at->format('d M Y') }}</span>
                                </div>

                                <h3 class="font-heading font-bold text-slate-800 text-sm sm:text-base leading-snug line-clamp-2 hover:text-gemar-gold-600 transition-colors">
                                    <a href="{{ route('ruang-belajar.show', $item->slug) }}">{{ $item->title }}</a>
                                </h3>
                            </div>

                            <a href="{{ route('ruang-belajar.show', $item->slug) }}" class="w-full border border-slate-200 text-slate-600 hover:text-gemar-navy-950 hover:bg-slate-50 font-bold py-2.5 rounded-xl text-center text-xs transition-colors mt-2">
                                Lihat Materi <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $contents->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200 text-slate-400 max-w-2xl mx-auto w-full">
                    <i class="fa-solid fa-folder-open text-5xl mb-4 block text-slate-300"></i>
                    <h4 class="font-heading font-bold text-slate-700 mb-1">Materi Belum Tersedia</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">Belum ada konten bimbingan belajar yang dipublikasikan dalam kategori ini. Silakan periksa kembali nanti.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
