@extends('layouts.public')

@section('title', $program->name)

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <a href="/programs" class="text-gemar-gold-500 font-bold hover:text-white transition-colors text-sm"><i class="fa-solid fa-arrow-left-long mr-2"></i> Kembali ke Daftar Program</a>
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-white">{{ $program->name }}</h1>
            <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-wider text-slate-400">
                <span><i class="fa-solid fa-bullseye text-gemar-gold-500 mr-1.5"></i> Target: {{ $program->target }} Pemuda</span>
                <span>|</span>
                <span>Status: <strong class="text-gemar-gold-500">{{ strtoupper($program->status) }}</strong></span>
            </div>
        </div>
    </section>

    <!-- Program Detail Content -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-16">
            <!-- Left description column -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                @if($program->photo)
                    <div class="w-full rounded-3xl overflow-hidden border border-slate-200 p-2 shadow-sm bg-slate-50">
                        <img src="{{ $program->photo }}" alt="{{ $program->name }}" class="w-full h-[350px] sm:h-[400px] object-cover rounded-2xl">
                    </div>
                @endif
                
                <div>
                    <h2 class="font-heading font-extrabold text-2xl text-gemar-navy-950 mb-4 pb-2 border-b border-slate-100">Tentang Program</h2>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-wrap">
                        {!! $program->description !!}
                    </div>
                </div>
            </div>

            <!-- Right sidebar with related events -->
            <div class="lg:col-span-1">
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm flex flex-col gap-6 sticky top-28">
                    <h3 class="font-heading font-bold text-gemar-navy-950 text-xl border-b border-slate-200 pb-3"><i class="fa-regular fa-calendar-days text-gemar-gold-500 mr-2"></i> Agenda Terkait</h3>
                    
                    <div class="flex flex-col gap-4">
                        @forelse($events as $event)
                            <a href="/events/{{ $event->slug }}" class="group block bg-white border border-slate-100 hover:border-gemar-gold-300 p-4 rounded-2xl shadow-inner transition-all">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider mb-2
                                    {{ $event->status == 'running' ? 'bg-green-100 text-green-700' : ($event->status == 'upcoming' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $event->status }}
                                </span>
                                <h4 class="font-heading font-bold text-gemar-navy-950 text-sm leading-snug group-hover:text-gemar-gold-600 transition-colors mb-1">
                                    {{ $event->name }}
                                </h4>
                                <span class="text-[10px] text-slate-400 font-semibold block"><i class="fa-solid fa-calendar-day mr-1"></i> {{ $event->start_date->format('d M Y') }}</span>
                            </a>
                        @empty
                            <div class="text-center py-8 text-slate-400 text-sm">
                                <i class="fa-regular fa-calendar-xmark text-2xl text-slate-300 mb-2 block"></i>
                                Belum ada event khusus untuk program ini.
                            </div>
                        @endforelse
                    </div>
                    
                    <div class="border-t border-slate-200 pt-6 flex flex-col gap-3">
                        <a href="/register-volunteer" class="text-center bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3 rounded-xl text-sm transition-all shadow-md shadow-gemar-gold-500/10">
                            Ikut Gabung Relawan
                        </a>
                        <a href="/campaigns" class="text-center border border-gemar-navy-800 text-gemar-navy-900 hover:bg-slate-100 font-bold py-3 rounded-xl text-sm transition-all">
                            Dukung Melalui Donasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
