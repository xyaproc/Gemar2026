@extends('layouts.public')

@section('title', 'Agenda Kegiatan')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Kalender Aksi</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Event & Kegiatan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Ikuti berbagai agenda pelatihan kepemimpinan, aksi peduli sosial kemanusiaan, dan forum diskusi pemuda.
            </p>
        </div>
    </section>

    <!-- Event Filter & Catalog -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Status Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-16 border-b border-slate-200 pb-6">
                <a href="/events?status=all" class="px-5 py-2.5 rounded-full text-sm font-bold transition-all border
                    {{ $status === 'all' ? 'bg-gemar-navy-950 text-white border-gemar-navy-950' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    Semua Kegiatan
                </a>
                <a href="/events?status=upcoming" class="px-5 py-2.5 rounded-full text-sm font-bold transition-all border
                    {{ $status === 'upcoming' ? 'bg-gemar-navy-950 text-white border-gemar-navy-950' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    Akan Datang (Upcoming)
                </a>
                <a href="/events?status=running" class="px-5 py-2.5 rounded-full text-sm font-bold transition-all border
                    {{ $status === 'running' ? 'bg-gemar-navy-950 text-white border-gemar-navy-950' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    Sedang Berjalan (Running)
                </a>
                <a href="/events?status=finished" class="px-5 py-2.5 rounded-full text-sm font-bold transition-all border
                    {{ $status === 'finished' ? 'bg-gemar-navy-950 text-white border-gemar-navy-950' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    Selesai (Finished)
                </a>
            </div>

            <!-- Event Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($events as $event)
                    <div class="bg-slate-50 border border-slate-100 rounded-3xl overflow-hidden flex flex-col justify-between h-full group hover:shadow-md transition-all">
                        <div>
                            <!-- Photo (optional) -->
                            @if($event->photo)
                                <div class="h-44 w-full overflow-hidden bg-gemar-navy-950">
                                    <img src="{{ $event->photo }}" alt="{{ $event->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </div>
                            @endif

                            <div class="p-6">
                                <!-- Date Badge -->
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-700 w-12 h-12 rounded-2xl flex flex-col items-center justify-center font-heading flex-shrink-0">
                                        <span class="text-lg font-extrabold -mb-1">{{ $event->start_date->format('d') }}</span>
                                        <span class="text-[8px] uppercase font-bold tracking-wider">{{ $event->start_date->format('M') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block"><i class="fa-solid fa-clock mr-1"></i> Waktu Pelaksanaan</span>
                                        <span class="text-xs text-slate-600 font-semibold">{{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i') }} WIB</span>
                                    </div>
                                </div>

                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider mb-3
                                    {{ $event->status == 'running' ? 'bg-green-100 text-green-700' : ($event->status == 'upcoming' ? 'bg-blue-100 text-blue-700' : 'bg-slate-200 text-slate-700') }}">
                                    {{ $event->status }}
                                </span>
                                
                                <h3 class="font-heading font-bold text-lg text-gemar-navy-950 mb-2 leading-snug group-hover:text-gemar-gold-600 transition-colors">
                                    {{ $event->name }}
                                </h3>
                                <p class="text-slate-500 text-xs leading-relaxed">
                                    {{ Str::limit($event->description, 110) }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 border-t border-slate-200 bg-slate-100/50 flex flex-col gap-3">
                            <span class="text-xs text-slate-400"><i class="fa-solid fa-location-dot text-gemar-gold-500 mr-2"></i>{{ $event->location }}</span>
                            <a href="/events/{{ $event->slug }}" class="text-center bg-gemar-navy-950 hover:bg-gemar-gold-500 hover:text-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs transition-all">
                                Selengkapnya & Daftar
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-slate-50 border border-slate-100 rounded-3xl">
                        <i class="fa-solid fa-calendar-xmark text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500">Tidak ada event dalam kategori ini.</span>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-16">
                {{ $events->appends(['status' => $status])->links() }}
            </div>
        </div>
    </section>
@endsection
