@extends('layouts.public')

@section('title', $content->title . ' - Ruang Belajar')

@section('content')
    <!-- Main Detail Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Left Side: Content Detail -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <!-- Back Link -->
                <a href="{{ route('ruang-belajar.category', $content->category->slug) }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1.5 self-start">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke {{ $content->category->name }}
                </a>

                <!-- Meta Header -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-gemar-gold-100 text-gemar-gold-800">
                            {{ $content->category->name }}
                        </span>
                        <span class="text-[10px] text-slate-400 font-bold"><i class="fa-regular fa-calendar mr-1"></i> Dipublikasi: {{ $content->created_at->format('d M Y') }}</span>
                    </div>
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-800 leading-tight">{{ $content->title }}</h1>
                </div>

                <!-- Video Embed Player (if video type and link is provided) -->
                @if($content->content_type === 'video' && $content->link_url)
                    <div class="w-full aspect-video rounded-3xl overflow-hidden shadow-md bg-black">
                        <!-- Convert YouTube link to embed link if normal watch url is provided -->
                        @php
                            $embedUrl = $content->link_url;
                            if (Str::contains($content->link_url, 'youtube.com/watch?v=')) {
                                $embedUrl = Str::replaceFirst('watch?v=', 'embed/', $content->link_url);
                            } elseif (Str::contains($content->link_url, 'youtu.be/')) {
                                $parts = explode('youtu.be/', $content->link_url);
                                $embedUrl = 'https://www.youtube.com/embed/' . end($parts);
                            }
                        @endphp
                        <iframe class="w-full h-full" src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                    </div>
                @endif

                <!-- Attachment / Document Download Card (if present) -->
                @if($content->file_path)
                    <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center text-xl flex-shrink-0">
                                <i class="fa-solid fa-file-pdf"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold text-slate-800 text-sm">Lampiran Berkas Pendukung</h4>
                                <p class="text-[10px] text-slate-400 font-medium">Format: PDF/Dokumen. Silakan unduh untuk pengerjaan soal atau materi bimbingan.</p>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank" class="bg-red-650 hover:bg-red-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-cloud-arrow-down"></i> Unduh Berkas
                        </a>
                    </div>
                @endif

                <!-- Content Text Body -->
                <div class="prose max-w-none text-slate-700 text-xs sm:text-sm leading-relaxed border-t border-slate-100 pt-6">
                    {!! $content->body !!}
                </div>
            </div>

            <!-- Right Side: Sidebar Related Contents -->
            <div class="flex flex-col gap-6">
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm">
                    <h3 class="font-heading font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 pb-2 border-b border-slate-250"><i class="fa-solid fa-book-open text-gemar-gold-500 mr-1.5"></i> Materi Terkait</h3>
                    
                    <div class="flex flex-col gap-4">
                        @forelse($relatedContents as $rel)
                            <div class="flex flex-col gap-1.5 group">
                                <span class="text-[9px] uppercase font-bold text-slate-400">{{ $rel->created_at->format('d M Y') }}</span>
                                <h4 class="font-heading font-bold text-xs text-slate-700 group-hover:text-gemar-gold-600 leading-snug transition-colors line-clamp-2">
                                    <a href="{{ route('ruang-belajar.show', $rel->slug) }}">{{ $rel->title }}</a>
                                </h4>
                            </div>
                            <hr class="border-slate-200 last:hidden">
                        @empty
                            <span class="text-xs text-slate-400">Tidak ada materi terkait lainnya.</span>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
