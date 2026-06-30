@extends('layouts.public')

@section('title', 'Berita & Artikel')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Kabar Yayasan</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Berita & Artikel Inspiratif</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Ikuti rilis berita resmi, opini kepemudaan, cerita pengabdian, dan gagasan literasi dari pengurus yayasan GEMAR.
            </p>
        </div>
    </section>

    <!-- News List Catalog -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Search Bar -->
            <div class="max-w-xl mx-auto mb-16">
                <form action="/news" method="GET" class="relative">
                    <input type="text" name="search" placeholder="Cari judul berita atau artikel..." value="{{ $search }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-2xl pl-5 pr-12 py-3.5 text-sm transition-all shadow-inner">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-gemar-navy-950">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                    </button>
                </form>
                @if($search)
                    <div class="text-center mt-3 text-xs text-slate-400 font-semibold">
                        Menampilkan hasil pencarian untuk: <strong class="text-gemar-navy-950">"{{ $search }}"</strong> | <a href="/news" class="text-gemar-gold-600 underline">Reset</a>
                    </div>
                @endif
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($news as $article)
                    <div class="group bg-slate-50 border border-slate-100 hover:border-gemar-gold-200 rounded-3xl overflow-hidden flex flex-col justify-between h-full shadow-sm hover:shadow-md transition-all duration-300">
                        <div>
                            <!-- Photo Thumbnail -->
                            <div class="h-48 w-full overflow-hidden bg-gemar-navy-950 relative">
                                @if($article->photo)
                                    <img src="{{ $article->photo }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-white">
                                        <i class="fa-regular fa-newspaper text-4xl text-gemar-gold-500/50"></i>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4 bg-gemar-navy-950/80 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full border border-gemar-navy-850 tracking-wider">
                                    {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}
                                </div>
                            </div>

                            <div class="p-6 flex flex-col gap-3">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400"><i class="fa-regular fa-user mr-1.5 text-gemar-gold-600"></i>{{ $article->author->name }}</span>
                                <h3 class="font-heading font-bold text-lg text-gemar-navy-950 leading-snug group-hover:text-gemar-gold-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="text-slate-500 text-xs leading-relaxed mt-1">
                                    {!! Str::limit(strip_tags($article->content), 120) !!}
                                </div>
                            </div>
                        </div>

                        <div class="p-6 border-t border-slate-200/60 flex items-center justify-between">
                            <a href="/news/{{ $article->slug }}" class="inline-flex items-center text-xs font-bold text-gemar-navy-900 hover:text-gemar-gold-600 transition-colors">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right text-[10px] ml-2 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-slate-50 border border-slate-100 rounded-3xl">
                        <i class="fa-regular fa-folder-open text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500 text-sm">Tidak ditemukan artikel berita.</span>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-16">
                {{ $news->appends(['search' => $search])->links() }}
            </div>
        </div>
    </section>
@endsection
