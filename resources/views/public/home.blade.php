@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Banner Carousel Section -->
    <section x-data="{ 
        activeSlide: 0, 
        slidesCount: {{ $banners->count() > 0 ? $banners->count() : 2 }},
        next() { this.activeSlide = (this.activeSlide + 1) % this.slidesCount },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.slidesCount) % this.slidesCount },
        autoplay() { setInterval(() => { this.next() }, 7000) }
    }" x-init="autoplay()" class="relative bg-gemar-navy-950 text-white overflow-hidden h-[600px] md:h-[650px] lg:h-[700px] flex items-center">
        
        <!-- Banners Loop -->
        @if($banners->count() > 0)
            @foreach($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" 
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute inset-0 z-10">
                    <!-- Overlay dark gradient -->
                    <div class="absolute inset-0 bg-gradient-to-r from-gemar-navy-950 via-gemar-navy-950/70 to-transparent z-20"></div>
                    @if($banner->image)
                        <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <!-- fallback clean gradient background -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-900 to-gemar-navy-800"></div>
                    @endif
                    
                    <!-- Content Inside Slide -->
                    <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center">
                        <div class="max-w-2xl text-left">
                            <span class="inline-block text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm mb-4 bg-gemar-navy-900/60 px-4 py-1.5 rounded-full border border-gemar-navy-800">GEMAR Indonesia</span>
                            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                                {{ $banner->title }}
                            </h1>
                            <p class="text-base sm:text-lg text-slate-300 mb-8 leading-relaxed font-sans font-light">
                                {{ $banner->subtitle }}
                            </p>
                            <div class="flex flex-wrap gap-4">
                                @if($banner->cta_link)
                                    <a href="{{ $banner->cta_link }}" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all shadow-md shadow-gemar-gold-500/20">
                                        {{ $banner->cta_text ?? 'Selengkapnya' }}
                                    </a>
                                @endif
                                <a href="/about" class="border border-white/30 hover:border-white text-white px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all hover:bg-white/10">
                                    Profil Yayasan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- Fallback Slide 1 -->
            <div x-show="activeSlide === 0" class="absolute inset-0 z-10 bg-gradient-to-tr from-gemar-navy-950 to-gemar-navy-900">
                <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center">
                    <div class="max-w-2xl text-left">
                        <span class="inline-block text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-sm mb-4">GEMAR Indonesia</span>
                        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                            Mempersiapkan Generasi Peduli Bonus Demografi
                        </h1>
                        <p class="text-base sm:text-lg text-slate-300 mb-8 leading-relaxed font-light">
                            Komunitas anak muda yang menginspirasi sesama untuk memanfaatkan usia produktif sebaik mungkin dengan kreativitas dan kepemimpinan.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/campaigns" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all shadow-md">
                                Donasi Sekarang
                            </a>
                            <a href="/about" class="border border-white/30 hover:border-white text-white px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all hover:bg-white/10">
                                Profil Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fallback Slide 2 -->
            <div x-show="activeSlide === 1" class="absolute inset-0 z-10 bg-gradient-to-tr from-gemar-navy-950 via-slate-900 to-gemar-navy-950">
                <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center">
                    <div class="max-w-2xl text-left">
                        <span class="inline-block text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-sm mb-4">Aksi Nyata Pemuda</span>
                        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                            Kolaborasi Coaching Kepemimpinan Dunia
                        </h1>
                        <p class="text-base sm:text-lg text-slate-300 mb-8 leading-relaxed font-light">
                            Forum GEMAR Batch 3 berkolaborasi dengan Beyond Success dari John C. Maxwell untuk membentuk karakter pemimpin masa depan.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/register-volunteer" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all shadow-md">
                                Gabung Relawan
                            </a>
                            <a href="/events" class="border border-white/30 hover:border-white text-white px-8 py-3.5 rounded-xl text-base font-bold tracking-wide transition-all hover:bg-white/10">
                                Lihat Kegiatan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Slide Indicators -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-40 flex items-center gap-3 bg-gemar-navy-900/40 px-4 py-2 rounded-full border border-white/10">
            <template x-for="i in slidesCount" :key="i">
                <button @click="activeSlide = i-1" 
                        class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                        :class="activeSlide === (i-1) ? 'bg-gemar-gold-500 w-8' : 'bg-white/40 hover:bg-white'"></button>
            </template>
        </div>

        <!-- Slide Controls Arrows -->
        <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-40 w-12 h-12 rounded-xl bg-gemar-navy-900/50 border border-white/10 text-white flex items-center justify-center hover:bg-gemar-gold-500 hover:text-gemar-navy-950 transition-all select-none">
            <i class="fa-solid fa-chevron-left text-lg"></i>
        </button>
        <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-40 w-12 h-12 rounded-xl bg-gemar-navy-900/50 border border-white/10 text-white flex items-center justify-center hover:bg-gemar-gold-500 hover:text-gemar-navy-950 transition-all select-none">
            <i class="fa-solid fa-chevron-right text-lg"></i>
        </button>
    </section>

    <!-- Stats & Highlight Section -->
    <section class="relative z-30 -mt-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-8 md:p-12 grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 text-center">
            <div>
                <div class="text-gemar-navy-950 bg-gemar-gold-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gemar-gold-200">
                    <i class="fa-solid fa-heart-pulse text-2xl text-gemar-gold-600"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-heading font-extrabold text-gemar-navy-950 mb-1">
                    {{ \App\Models\Program::count() }}
                </div>
                <div class="text-xs sm:text-sm text-slate-400 font-bold uppercase tracking-wider">Program Aktif</div>
            </div>
            <div>
                <div class="text-gemar-navy-950 bg-gemar-gold-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gemar-gold-200">
                    <i class="fa-solid fa-calendar-check text-2xl text-gemar-gold-600"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-heading font-extrabold text-gemar-navy-950 mb-1">
                    {{ \App\Models\Event::count() }}
                </div>
                <div class="text-xs sm:text-sm text-slate-400 font-bold uppercase tracking-wider">Event Digelar</div>
            </div>
            <div>
                <div class="text-gemar-navy-950 bg-gemar-gold-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gemar-gold-200">
                    <i class="fa-solid fa-user-group text-2xl text-gemar-gold-600"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-heading font-extrabold text-gemar-navy-950 mb-1">
                    {{ \App\Models\Volunteer::count() + 145 }}
                </div>
                <div class="text-xs sm:text-sm text-slate-400 font-bold uppercase tracking-wider">Relawan Pemuda</div>
            </div>
            <div>
                <div class="text-gemar-navy-950 bg-gemar-gold-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gemar-gold-200">
                    <i class="fa-solid fa-hand-holding-dollar text-2xl text-gemar-gold-600"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-heading font-extrabold text-gemar-navy-950 mb-1">
                    Rp {{ number_format(\App\Models\Donation::where('status', 'verified')->sum('amount') / 1000000, 1) }}M
                </div>
                <div class="text-xs sm:text-sm text-slate-400 font-bold uppercase tracking-wider">Donasi Tersalurkan</div>
            </div>
        </div>
    </section>

    <!-- Brief Introduction Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Image Frame -->
            <div class="relative">
                <div class="absolute -inset-4 bg-gemar-gold-500/10 rounded-3xl -rotate-2"></div>
                <div class="relative bg-white rounded-3xl border border-slate-100 shadow-lg p-3">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&q=80&w=800" alt="Pemuda Inspiratif" class="rounded-2xl object-cover w-full h-[350px] sm:h-[400px]">
                </div>
            </div>

            <!-- Content -->
            <div class="flex flex-col gap-6">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Siapa Kami?</span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-gemar-navy-950 leading-tight">
                    Menginspirasi Pemuda Berkarya dan Peduli Masa Depan Bangsa
                </h2>
                <p class="text-slate-600 leading-relaxed font-sans text-base">
                    Didirikan sejak tahun 2021, **Generasi Emas Berkarya (GEMAR)** adalah yayasan pemuda independen yang bertekad membantu mengarahkan energi produktif anak muda dalam menghadapi puncak bonus demografi Indonesia.
                </p>
                <p class="text-slate-600 leading-relaxed font-sans text-base">
                    Kami fokus pada pembentukan karakter pemimpin yang peka sosial, kreatif berkarya, inovatif, dan berintegritas untuk kemajuan sosial masyarakat sekitar.
                </p>
                <div class="pt-4 border-t border-slate-200 grid grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-1"><i class="fa-solid fa-shield-halved text-gemar-gold-500 mr-2"></i> Kredibel</h4>
                        <p class="text-xs text-slate-400">Terdaftar secara hukum dan memiliki laporan program yang transparan.</p>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-1"><i class="fa-solid fa-users text-gemar-gold-500 mr-2"></i> Kolaboratif</h4>
                        <p class="text-xs text-slate-400">Bekerja sama dengan berbagai instansi kepemudaan berskala nasional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Highlight Section -->
    <section class="py-24 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-2xl mx-auto mb-16 flex flex-col gap-4">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Program Utama</span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-gemar-navy-950">
                    Aktivitas & Pemberdayaan Pemuda
                </h2>
                <p class="text-slate-500">
                    Kami merancang program berkelanjutan di bidang kepemimpinan, aksi pengabdian sosial, dan publikasi literasi.
                </p>
            </div>

            <!-- Program Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($programs as $program)
                    <div class="group bg-slate-50 rounded-3xl border border-slate-100 hover:border-gemar-gold-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col h-full">
                        <div class="relative h-48 overflow-hidden">
                            @if($program->photo)
                                <img src="{{ $program->photo }}" alt="{{ $program->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-gemar-navy-900 to-gemar-navy-800 flex items-center justify-center text-white">
                                    <i class="fa-solid fa-layer-group text-4xl text-gemar-gold-500/50"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-gemar-navy-950/80 text-gemar-gold-500 text-xs font-bold px-3 py-1 rounded-full border border-gemar-navy-800">
                                {{ strtoupper($program->status) }}
                            </div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow gap-4">
                            <h3 class="font-heading font-bold text-xl text-gemar-navy-950 group-hover:text-gemar-gold-600 transition-colors">
                                {{ $program->name }}
                            </h3>
                            <p class="text-slate-500 text-sm leading-relaxed flex-grow">
                                {{ Str::limit($program->description, 130) }}
                            </p>
                            <a href="/programs/{{ $program->slug }}" class="mt-4 inline-flex items-center text-sm font-bold text-gemar-navy-900 hover:text-gemar-gold-600 transition-colors">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right text-xs ml-2 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-6 mb-16">
                <div>
                    <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Agenda Terdekat</span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-gemar-navy-950 mt-2">
                        Event & Aksi Sosial Mendatang
                    </h2>
                </div>
                <a href="/events" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-6 py-3 rounded-xl text-sm transition-all shadow-sm">
                    Lihat Semua Event
                </a>
            </div>

            <!-- Event Card Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($events as $event)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between h-full group hover:shadow-md transition-shadow overflow-hidden">
                        <div>
                            @if($event->photo)
                                <div class="h-44 -mx-6 -mt-6 mb-6 overflow-hidden bg-gemar-navy-950 relative">
                                    <img src="{{ $event->photo }}" alt="{{ $event->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </div>
                            @endif
                            
                            <!-- Date Badge -->
                            <div class="flex items-center gap-4 mb-6">
                                <div class="bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-700 w-14 h-14 rounded-2xl flex flex-col items-center justify-center font-heading">
                                    <span class="text-xl font-extrabold -mb-1">{{ $event->start_date->format('d') }}</span>
                                    <span class="text-[9px] uppercase font-bold tracking-wider">{{ $event->start_date->format('M') }}</span>
                                </div>
                                <div>
                                    <span class="text-xs uppercase font-extrabold tracking-widest text-slate-400 block">Status Event</span>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $event->status == 'running' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $event->status == 'running' ? 'Sedang Jalan' : 'Akan Datang' }}
                                    </span>
                                </div>
                            </div>
                            <h3 class="font-heading font-bold text-lg text-gemar-navy-950 mb-3 group-hover:text-gemar-gold-600 transition-colors">
                                {{ $event->name }}
                            </h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6">
                                {{ Str::limit($event->description, 110) }}
                            </p>
                        </div>
                        
                        <div class="border-t border-slate-100 pt-4 flex flex-col gap-3">
                            <span class="text-xs text-slate-400"><i class="fa-solid fa-location-dot text-gemar-gold-500 mr-2"></i>{{ $event->location }}</span>
                            <a href="/events/{{ $event->slug }}" class="text-center bg-slate-50 hover:bg-gemar-gold-500 hover:text-gemar-navy-950 text-gemar-navy-900 font-bold py-2.5 rounded-xl text-xs transition-all border border-slate-100">
                                Info Detail & Daftar
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-slate-100 shadow-sm">
                        <i class="fa-regular fa-calendar-xmark text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500 text-sm font-semibold">Saat ini belum ada event aktif mendatang.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Campaigns Section -->
    <section class="py-24 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 flex flex-col gap-4">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Donasi Sosial</span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-gemar-navy-950">
                    Bantu Perubahan Melalui Campaign
                </h2>
                <p class="text-slate-500">
                    Salurkan donasi Anda secara aman ke berbagai program sosial kepemudaan yang diorganisir oleh GEMAR.
                </p>
            </div>

            <!-- Campaign Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($campaigns as $campaign)
                    @php
                        $percentage = $campaign->target_amount > 0 ? min(round(($campaign->raised_amount / $campaign->target_amount) * 100), 100) : 0;
                    @endphp
                    <div class="bg-slate-50 border border-slate-100 hover:border-gemar-gold-200 rounded-3xl overflow-hidden flex flex-col h-full shadow-sm hover:shadow-md transition-all">
                        <div class="relative h-48">
                            <img src="{{ $campaign->photo ?? 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                            <div class="absolute bottom-4 left-4 bg-gemar-gold-500 text-gemar-navy-950 text-xs font-black px-3 py-1 rounded-full uppercase">
                                Active
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow gap-4 justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-lg text-gemar-navy-950 mb-2 leading-snug hover:text-gemar-gold-600 transition-colors">
                                    <a href="/campaigns/{{ $campaign->slug }}">{{ $campaign->title }}</a>
                                </h3>
                                <p class="text-slate-500 text-xs leading-relaxed mb-4">
                                    {{ Str::limit($campaign->description, 100) }}
                                </p>
                            </div>

                            <div>
                                <!-- Progress Bar -->
                                <div class="flex justify-between items-center text-xs font-bold mb-1">
                                    <span class="text-gemar-navy-900">Rp {{ number_format($campaign->raised_amount, 0, ',', '.') }}</span>
                                    <span class="text-slate-400">{{ $percentage }}%</span>
                                </div>
                                <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden mb-4">
                                    <div class="bg-gemar-gold-500 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                </div>
                                <div class="flex justify-between items-center text-[10px] text-slate-400 uppercase font-bold mb-4">
                                    <span>Target: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                                    <span>{{ $campaign->end_date ? $campaign->end_date->diffForHumans() : 'Selamanya' }}</span>
                                </div>

                                <a href="/campaigns/{{ $campaign->slug }}" class="block text-center bg-gemar-navy-950 hover:bg-gemar-gold-500 hover:text-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs tracking-wider uppercase transition-all">
                                    Donasikan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials & Reviews -->
    <section class="py-24 bg-slate-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 flex flex-col gap-4">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Testimoni Dampak</span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-gemar-navy-950">
                    Kata Mereka tentang GEMAR
                </h2>
            </div>

            <!-- Testimonial List -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($testimonials as $testi)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 flex flex-col gap-6 justify-between">
                        <p class="text-slate-600 italic text-base leading-relaxed">
                            "{{ $testi->quote }}"
                        </p>
                        <div class="flex items-center gap-4">
                            <img src="{{ $testi->photo ?? 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200' }}" alt="{{ $testi->client_name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-100">
                            <div>
                                <h4 class="font-heading font-bold text-gemar-navy-950 text-sm mb-0.5">{{ $testi->client_name }}</h4>
                                <span class="text-xs text-slate-400 block">{{ $testi->role_or_title }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Partners Logos Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h4 class="text-xs uppercase font-extrabold tracking-widest text-slate-400 mb-8">Berkolaborasi Dengan Lembaga Kredibel</h4>
            <div class="flex flex-wrap items-center justify-center gap-12 sm:gap-20">
                @foreach($partners as $partner)
                    <a href="{{ $partner->website_url ?? '#' }}" target="_blank" title="{{ $partner->name }}" class="grayscale hover:grayscale-0 opacity-50 hover:opacity-100 transition-all">
                        <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="h-10 object-contain">
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Call to Actions -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-gemar-gold-500/5 blur-3xl"></div>
        <div class="absolute -left-24 -top-24 w-96 h-96 rounded-full bg-blue-500/5 blur-3xl"></div>
        
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 flex flex-col gap-6">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Mari Berpartisipasi</span>
            <h2 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Bersama Kita Wujudkan Generasi Emas Indonesia
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base">
                Setiap donasi atau kesediaan Anda menjadi relawan adalah dorongan nyata bagi keberlangsungan kegiatan kepemudaan nasional yayasan.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-6">
                <a href="/register-volunteer" class="border border-white/20 hover:border-white text-white px-8 py-3.5 rounded-xl font-bold tracking-wide transition-all hover:bg-white/10 text-sm sm:text-base">
                    Menjadi Relawan
                </a>
                <a href="/campaigns" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 px-8 py-3.5 rounded-xl font-bold tracking-wide transition-all shadow-md shadow-gemar-gold-500/10 text-sm sm:text-base">
                    <i class="fa-solid fa-heart-circle-check mr-2"></i> Donasi Sekarang
                </a>
            </div>
        </div>
    </section>
@endsection
