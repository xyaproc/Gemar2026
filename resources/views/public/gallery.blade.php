@extends('layouts.public')

@section('title', 'Galeri Dokumentasi')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Dokumentasi Aksi</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Galeri Foto & Video</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Dokumentasi visual dari berbagai aksi sosial pengabdian, forum kepemimpinan, podcast inspiratif, dan program tahunan GEMAR.
            </p>
        </div>
    </section>

    <!-- Gallery Tabs Section -->
    <section x-data="{ activeTab: 'photos' }" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tab Headers -->
            <div class="flex justify-center items-center gap-4 mb-16 border-b border-slate-200 pb-6">
                <button @click="activeTab = 'photos'" 
                        :class="activeTab === 'photos' ? 'bg-gemar-navy-950 text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                        class="px-6 py-3 rounded-xl text-sm font-bold border border-transparent transition-all">
                    <i class="fa-regular fa-image mr-2"></i> Galeri Foto
                </button>
                <button @click="activeTab = 'videos'" 
                        :class="activeTab === 'videos' ? 'bg-gemar-navy-950 text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                        class="px-6 py-3 rounded-xl text-sm font-bold border border-transparent transition-all">
                    <i class="fa-solid fa-play mr-2"></i> Galeri Video (YouTube)
                </button>
            </div>

            <!-- Photos Section Content -->
            <div x-show="activeTab === 'photos'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($photos as $photo)
                    <div class="group bg-slate-50 border border-slate-100 rounded-3xl p-3 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between">
                        <div class="relative rounded-2xl overflow-hidden h-56 bg-gemar-navy-950">
                            <img src="{{ $photo->file_path_or_url }}" alt="{{ $photo->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-3">
                            <h4 class="font-heading font-bold text-gemar-navy-950 text-sm leading-snug">
                                {{ $photo->title ?? 'Dokumentasi Kegiatan' }}
                            </h4>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-slate-50 rounded-3xl border border-slate-100">
                        <i class="fa-regular fa-images text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500 text-sm">Belum ada dokumentasi foto yang diunggah.</span>
                    </div>
                @endforelse
            </div>

            <!-- Videos Section Content -->
            <div x-show="activeTab === 'videos'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($videos as $video)
                    <div class="bg-slate-50 border border-slate-100 rounded-3xl p-4 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between">
                        <!-- Responsive Video container -->
                        <div class="relative rounded-2xl overflow-hidden bg-gemar-navy-950 pb-[56.25%] h-0">
                            <!-- Safe Embed with Sandboxing -->
                            <iframe class="absolute top-0 left-0 w-full h-full" 
                                    src="{{ $video->file_path_or_url }}" 
                                    title="{{ $video->title }}" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                        <div class="pt-4 px-2">
                            <h4 class="font-heading font-bold text-gemar-navy-950 text-sm sm:text-base leading-snug">
                                {{ $video->title ?? 'Video Kegiatan GEMAR' }}
                            </h4>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-16 bg-slate-50 rounded-3xl border border-slate-100">
                        <i class="fa-solid fa-video-slash text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500 text-sm">Belum ada video dokumentasi yang disematkan.</span>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
