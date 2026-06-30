@extends('layouts.public')

@section('title', 'Program Batch Learning')

@section('content')
    <!-- Header -->
    <section class="bg-gemar-navy-950 text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Batch Learning & Event</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Program Pembelajaran GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Ikuti kelas pembimbingan intensif kepemimpinan dan penulisan untuk mengasah wawasan serta kontribusi nyata Anda.
            </p>
        </div>
    </section>

    <!-- Main List Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h2 class="font-heading font-bold text-slate-800 text-lg sm:text-xl"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Daftar Batch Tersedia</h2>
                    <p class="text-xs text-slate-400 mt-0.5 font-semibold">Tinjau dan ikuti program yang paling sesuai dengan kebutuhan akselerasi Anda.</p>
                </div>
                <a href="{{ route('member.dashboard') }}" class="text-xs font-bold text-gemar-navy-900 hover:text-gemar-gold-600 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
                </a>
            </div>

            <!-- Alerts -->
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-3.5 rounded-2xl flex items-center gap-3">
                    <i class="fa-solid fa-circle-xmark text-red-600 text-lg flex-shrink-0"></i>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Batch Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($batches as $batch)
                    @php
                        $isEnrolled = in_array($batch->id, $myEnrolledBatchIds);
                    @endphp

                    <div class="border border-slate-200 rounded-3xl p-6 hover:shadow-md hover:border-gemar-gold-550 transition-all flex flex-col justify-between gap-6">
                        <div class="flex flex-col gap-4">
                            <div class="flex justify-between items-start">
                                <span class="inline-block px-2.5 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider
                                    {{ $batch->status === 'upcoming' ? 'bg-blue-50 text-blue-600' : ($batch->status === 'ongoing' ? 'bg-green-50 text-green-600' : 'bg-slate-150 text-slate-600') }}">
                                    @if($batch->status === 'upcoming') Akan Datang @elseif($batch->status === 'ongoing') Sedang Berjalan @else Selesai @endif
                                </span>
                                @if($batch->quota)
                                    <span class="text-[10px] text-slate-400 font-bold"><i class="fa-solid fa-users mr-1"></i> Sisa Kuota: {{ max(0, $batch->quota - $batch->participants_count) }} / {{ $batch->quota }}</span>
                                @endif
                            </div>
                            
                            <div>
                                <h3 class="font-heading font-extrabold text-slate-800 text-base sm:text-lg leading-snug">{{ $batch->name }}</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-2 line-clamp-3">{{ $batch->description }}</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex justify-between items-center gap-4 flex-wrap">
                            <div class="text-[10px] text-slate-400 font-medium">
                                <span class="block"><i class="fa-regular fa-calendar-days mr-1 text-slate-350"></i> Periode: {{ $batch->start_date->format('d M Y') }} - {{ $batch->end_date->format('d M Y') }}</span>
                                <span class="block mt-0.5"><i class="fa-solid fa-award mr-1 text-slate-350"></i> KKM Kelulusan: <strong>{{ $batch->passing_grade }}</strong></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('batches.show', $batch->slug) }}" class="border border-slate-200 text-slate-600 hover:text-slate-800 font-bold px-3 py-2 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                                    Detail Kelas
                                </a>
                                @if($isEnrolled)
                                    <span class="bg-green-100 text-green-700 font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-1">
                                        <i class="fa-solid fa-circle-check"></i> Terdaftar
                                    </span>
                                @elseif($batch->status === 'completed')
                                    <span class="bg-slate-100 text-slate-400 font-bold px-4 py-2 rounded-xl text-xs">
                                        Pendaftaran Ditutup
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('batches.register', $batch->slug) }}">
                                        @csrf
                                        <button type="submit" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold px-4 py-2 rounded-xl text-xs shadow-xs transition-colors">
                                            Daftar Sekarang
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-16 bg-slate-50 rounded-3xl border border-dashed border-slate-200 text-slate-400">
                        <i class="fa-solid fa-calendar-xmark text-4xl mb-3 block text-slate-300"></i>
                        Belum ada program kelas Batch Learning yang dibuka saat ini.
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
