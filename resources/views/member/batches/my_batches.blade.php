@extends('layouts.public')

@section('title', 'Rapor & Sertifikat Saya')

@section('content')
    <!-- Header -->
    <section class="bg-gemar-navy-950 text-white py-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div>
                <span class="text-gemar-gold-500 text-xs uppercase font-extrabold tracking-widest font-heading">Akademik & Kelulusan</span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">Rapor & Sertifikat Belajar</h1>
            </div>
            <a href="{{ route('member.dashboard') }}" class="bg-gemar-navy-900 border border-gemar-navy-800 text-white hover:text-gemar-gold-500 font-bold px-4 py-2.5 rounded-xl text-xs transition-all">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Dashboard
            </a>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
            
            @forelse($participants as $part)
                <!-- Participant Batch Card -->
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col gap-6">
                    
                    <!-- Card Header Info -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-200">
                        <div>
                            <span class="text-[9px] uppercase font-black text-slate-400 tracking-widest block mb-0.5">Program Belajar</span>
                            <h3 class="font-heading font-extrabold text-slate-800 text-base sm:text-lg leading-tight">{{ $part->batch->name }}</h3>
                        </div>
                        
                        <div class="flex items-center gap-3 flex-shrink-0">
                            <!-- Passing status badge -->
                            @if($part->batch->status === 'completed')
                                <span class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $part->is_passed ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200' }}">
                                    {{ $part->is_passed ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-100 text-blue-700 border border-blue-200">
                                    Sedang Berjalan
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Scores Table per session -->
                    <div class="flex flex-col gap-3">
                        <h4 class="font-heading font-bold text-slate-800 text-xs sm:text-sm uppercase tracking-wider mb-2"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-1.5"></i> Detail Nilai Sesi</h4>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse bg-white border border-slate-150 rounded-2xl overflow-hidden">
                                <thead>
                                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                                        <th class="py-3 px-4">Nama Sesi Kelas</th>
                                        <th class="py-3 px-4">Tanggal Kelas</th>
                                        <th class="py-3 px-4 text-center">Bobot Maks</th>
                                        <th class="py-3 px-4 text-right">Nilai Diperoleh</th>
                                    </tr>
                                </thead>
                                <tbody class="text-slate-600">
                                    @php
                                        // Key scores by session ID
                                        $keyedScores = $part->scores->keyBy('batch_session_id');
                                    @endphp
                                    
                                    @forelse($part->batch->sessions as $session)
                                        @php
                                            $scoreEntry = $keyedScores->get($session->id);
                                        @endphp
                                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $session->name }}</td>
                                            <td class="py-3.5 px-4 text-slate-400 font-medium">{{ $session->session_date->format('d M Y - H:i') }}</td>
                                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">{{ $session->max_score }}</td>
                                            <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-800">
                                                @if($scoreEntry)
                                                    {{ $scoreEntry->score }}
                                                @else
                                                    <span class="text-slate-400 font-normal">Belum dinilai</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-6 text-slate-400">Jadwal sesi belum dirilis untuk program ini.</td>
                                        </tr>
                                    @endforelse
                                    
                                    <!-- Accumulative Total Row -->
                                    <tr class="bg-slate-50 border-t border-slate-200 font-bold text-slate-800">
                                        <td colspan="2" class="py-4 px-4 text-left uppercase tracking-wider text-[10px]">Total Nilai Akumulasi</td>
                                        <td class="py-4 px-4 text-center font-mono text-slate-450">{{ $part->batch->sessions->sum('max_score') }}</td>
                                        <td class="py-4 px-4 text-right font-mono text-gemar-gold-600 text-sm font-extrabold">{{ $part->total_score }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Certificate Box (if Passed) -->
                    @if($part->is_passed)
                        <div class="bg-purple-50/50 border border-purple-150 rounded-2xl p-5 mt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl flex-shrink-0 animate-bounce">
                                    <i class="fa-solid fa-award"></i>
                                </div>
                                <div>
                                    <h4 class="font-heading font-bold text-purple-900 text-sm">Selamat, Anda Dinyatakan Lulus!</h4>
                                    <p class="text-[10px] text-purple-700 font-medium">Sertifikat kelulusan resmi Anda telah terbit. Silakan unduh atau simpan link berkas.</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0 w-full sm:w-auto">
                                @if($part->certificate_link)
                                    <a href="{{ $part->certificate_link }}" target="_blank" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white font-bold px-5 py-2.5 rounded-xl text-center text-xs transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Sertifikat (Link)
                                    </a>
                                @endif
                                @if($part->certificate_path)
                                    <a href="{{ asset('storage/' . $part->certificate_path) }}" target="_blank" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white font-bold px-5 py-2.5 rounded-xl text-center text-xs transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-cloud-arrow-down"></i> Unduh Sertifikat (PDF)
                                    </a>
                                @endif
                            </div>
                        </div>
                    @elseif($part->batch->status === 'completed')
                        <!-- Completed but Failed Notice -->
                        <div class="bg-red-50/50 border border-red-150 rounded-2xl p-4 text-xs text-red-800 leading-relaxed">
                            <i class="fa-solid fa-circle-exclamation mr-1.5 text-red-600"></i> Maaf, nilai akumulasi Anda belum memenuhi KKM kelulusan sebesar <strong>{{ $part->batch->passing_grade }}</strong> untuk program ini.
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200 text-slate-400 max-w-xl mx-auto w-full">
                    <i class="fa-solid fa-award text-5xl mb-4 block text-slate-350"></i>
                    <h4 class="font-heading font-bold text-slate-700 mb-1">Rapor Belum Tersedia</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">Anda belum terdaftar dan berpartisipasi dalam program batch belajar apa pun. Mulai mendaftar batch terlebih dahulu.</p>
                </div>
            @endforelse

        </div>
    </section>
@endsection
