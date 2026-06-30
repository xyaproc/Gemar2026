@extends('layouts.public')

@section('title', $article->title)

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <a href="/news" class="text-gemar-gold-500 font-bold hover:text-white transition-colors text-sm"><i class="fa-solid fa-arrow-left-long mr-2"></i> Kembali ke Arsip Berita</a>
            <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-white leading-tight max-w-4xl">{{ $article->title }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-xs font-bold uppercase tracking-wider text-slate-400">
                <span><i class="fa-regular fa-calendar-days text-gemar-gold-500 mr-1.5"></i> {{ $article->published_at ? $article->published_at->format('d F Y') : $article->created_at->format('d F Y') }}</span>
                <span>|</span>
                <span><i class="fa-regular fa-user text-gemar-gold-500 mr-1.5"></i> Oleh: {{ $article->author->name }}</span>
            </div>
        </div>
    </section>

    <!-- Article Reader Content -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-16">
            
            <!-- Left Article Column -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                @if($article->photo)
                    <div class="w-full rounded-3xl overflow-hidden border border-slate-200 p-2 shadow-sm bg-slate-50">
                        <img src="{{ $article->photo }}" alt="{{ $article->title }}" class="w-full max-h-[450px] object-cover rounded-2xl">
                    </div>
                @endif
                
                <!-- HTML Content Output -->
                <article class="prose max-w-none prose-slate text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-wrap font-sans">
                    {!! $article->content !!}
                </article>
                
                <!-- Share Buttons -->
                <div class="border-t border-slate-200 pt-8 mt-4 flex flex-wrap items-center gap-4">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">Bagikan Artikel:</span>
                    <div class="flex gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank"
                           class="w-10 h-10 rounded-xl bg-green-500 text-white hover:bg-green-600 flex items-center justify-center transition-colors shadow-sm"><i class="fa-brands fa-whatsapp text-lg"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank"
                           class="w-10 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 flex items-center justify-center transition-colors shadow-sm"><i class="fa-brands fa-facebook-f text-base"></i></a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank"
                           class="w-10 h-10 rounded-xl bg-sky-500 text-white hover:bg-sky-600 flex items-center justify-center transition-colors shadow-sm"><i class="fa-brands fa-twitter text-base"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div class="lg:col-span-1">
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm flex flex-col gap-6 sticky top-28">
                    <h3 class="font-heading font-bold text-gemar-navy-950 text-xl border-b border-slate-200 pb-3"><i class="fa-regular fa-newspaper text-gemar-gold-500 mr-2"></i> Berita Terbaru</h3>
                    
                    <div class="flex flex-col gap-4">
                        @forelse($recent as $rec)
                            <a href="/news/{{ $rec->slug }}" class="group flex gap-4 items-center border-b border-slate-200 pb-4 last:border-0 last:pb-0">
                                @if($rec->photo)
                                    <img src="{{ $rec->photo }}" alt="{{ $rec->title }}" class="w-16 h-16 rounded-xl object-cover border border-slate-100 flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-gemar-navy-950 text-white flex items-center justify-center flex-shrink-0">
                                        <i class="fa-regular fa-newspaper text-xl text-gemar-gold-500/50"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-heading font-bold text-gemar-navy-950 text-xs sm:text-sm leading-snug group-hover:text-gemar-gold-600 transition-colors mb-1">
                                        {{ Str::limit($rec->title, 55) }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 font-semibold"><i class="fa-solid fa-calendar-day mr-1"></i> {{ $rec->published_at ? $rec->published_at->format('d M Y') : $rec->created_at->format('d M Y') }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-4 text-slate-400 text-xs">
                                Tidak ada berita terbaru lainnya.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
