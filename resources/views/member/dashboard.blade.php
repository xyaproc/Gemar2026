@extends('layouts.public')

@section('title', 'Member Dashboard')

@section('content')
    <!-- Dashboard Header Banner -->
    <section class="bg-gemar-navy-950 text-white py-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gemar-navy-900 border border-gemar-navy-800 text-gemar-gold-500 flex items-center justify-center font-bold text-2xl uppercase">
                    {{ substr($member->full_name, 0, 2) }}
                </div>
                <div>
                    <span class="text-gemar-gold-500 text-xs uppercase font-extrabold tracking-widest font-heading">Selamat Datang, Member!</span>
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">{{ $member->full_name }}</h1>
                    <p class="text-xs text-slate-400 mt-0.5"><i class="fa-solid fa-graduation-cap text-slate-500 mr-1"></i> Asal Instansi: {{ $member->institution }}</p>
                </div>
            </div>
            
            <!-- Quick Actions/Links -->
            <div class="flex flex-wrap gap-3">
                @if($whatsappGroupLink && $whatsappGroupLink !== '#')
                    <a href="{{ $whatsappGroupLink }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-3 rounded-xl text-xs shadow-md transition-colors flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i> Gabung Grup WA Resmi
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="border border-gemar-navy-800 hover:border-red-500 text-slate-350 hover:text-red-400 font-bold px-4 py-3 rounded-xl text-xs transition-colors">
                        <i class="fa-solid fa-power-off mr-1.5"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">
            
            <!-- Quick Alert / Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-3.5 rounded-2xl flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-green-600 text-lg flex-shrink-0"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Feature Portal Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Ruang Belajar Portal -->
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-800 text-base mb-1">Ruang Belajar</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Akses modul pembelajaran, soal latihan, dan video privat khusus member terdaftar.</p>
                    </div>
                    <a href="{{ route('ruang-belajar.index') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-center text-xs transition-colors">
                        Buka Ruang Belajar <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Batch Learning Portal -->
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-800 text-base mb-1">Batch Learning & Event</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Daftar kelas intensif kepemimpinan dan pantau sesi bimbingan belajar aktif.</p>
                    </div>
                    <a href="{{ route('batches.index') }}" class="w-full bg-amber-500 hover:bg-amber-600 text-gemar-navy-950 font-bold py-2.5 rounded-xl text-center text-xs transition-colors">
                        Lihat Batch Kelas <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Rapor & Sertifikat Portal -->
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i class="fa-solid fa-award text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-800 text-base mb-1">Rapor & Sertifikat</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Lihat rekapitulasi nilai sesi, status kelulusan batch, serta unduh sertifikat resmi.</p>
                    </div>
                    <a href="{{ route('member.my-batches') }}" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 rounded-xl text-center text-xs transition-colors">
                        Lihat Nilai & Sertifikat <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Active Enrolled Batches -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-bold text-slate-800 text-base sm:text-lg"><i class="fa-solid fa-chalkboard-user text-gemar-gold-500 mr-2"></i> Program Kelas yang Diikuti</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar program batch aktif yang sedang atau telah Anda selesaikan.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                                <th class="pb-3 pl-2">Nama Program Batch</th>
                                <th class="pb-3">Periode</th>
                                <th class="pb-3">Nilai Akumulasi</th>
                                <th class="pb-3">Status Kelulusan</th>
                                <th class="pb-3 text-right pr-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-600">
                            @forelse($myParticipants as $part)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 pl-2 font-bold text-slate-800">
                                        {{ $part->batch->name }}
                                    </td>
                                    <td class="py-4 text-slate-500">
                                        {{ $part->batch->start_date->format('d M Y') }} s/d {{ $part->batch->end_date->format('d M Y') }}
                                    </td>
                                    <td class="py-4 font-mono font-bold text-slate-800">
                                        {{ $part->total_score }} / {{ $part->batch->sessions->sum('max_score') }}
                                    </td>
                                    <td class="py-4">
                                        @if($part->batch->status === 'completed')
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                                {{ $part->is_passed ? 'bg-green-150 text-green-700' : 'bg-red-150 text-red-700' }}">
                                                {{ $part->is_passed ? 'Lulus' : 'Belum Lulus' }}
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-150 text-blue-700">
                                                Sedang Berjalan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-right pr-2">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('batches.show', $part->batch->slug) }}" class="text-gemar-gold-600 hover:underline font-bold">
                                                Detail Kelas
                                            </a>
                                            @if($part->is_passed)
                                                @if($part->certificate_link)
                                                    <a href="{{ $part->certificate_link }}" target="_blank" class="bg-purple-100 text-purple-700 font-bold px-2.5 py-1 rounded-lg hover:bg-purple-200 transition-colors flex items-center gap-1">
                                                        <i class="fa-solid fa-file-pdf"></i> Sertifikat (Link)
                                                    </a>
                                                @elseif($part->certificate_path)
                                                    <a href="{{ asset('storage/' . $part->certificate_path) }}" target="_blank" class="bg-purple-100 text-purple-700 font-bold px-2.5 py-1 rounded-lg hover:bg-purple-200 transition-colors flex items-center gap-1">
                                                        <i class="fa-solid fa-file-pdf"></i> Sertifikat (Unduh)
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-slate-400">Anda belum mendaftar di program batch manapun.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Open Batches Invitation -->
            @if($openBatches->count() > 0)
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                    <div class="mb-6">
                        <h3 class="font-heading font-bold text-slate-800 text-base sm:text-lg"><i class="fa-solid fa-circle-plus text-gemar-gold-500 mr-2"></i> Pendaftaran Batch Baru Dibuka</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Segera daftarkan diri Anda pada program pelatihan belajar terbaru Yayasan Gemar di bawah ini.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($openBatches as $batch)
                            <div class="border border-slate-150 rounded-2xl p-5 hover:border-gemar-gold-500 hover:shadow-sm transition-all flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-2">
                                    <div class="flex justify-between items-start gap-2">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider
                                            {{ $batch->status === 'upcoming' ? 'bg-blue-50 text-blue-600' : 'bg-green-50 text-green-600' }}">
                                            {{ $batch->status === 'upcoming' ? 'Akan Datang' : 'Berlangsung' }}
                                        </span>
                                        @if($batch->quota)
                                            <span class="text-[10px] text-slate-400 font-bold"><i class="fa-solid fa-users mr-1"></i> Kuota: {{ $batch->quota }}</span>
                                        @endif
                                    </div>
                                    <h4 class="font-heading font-bold text-slate-800 text-sm sm:text-base leading-snug">{{ $batch->name }}</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">{{ $batch->description }}</p>
                                </div>

                                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                                    <div class="text-[10px] text-slate-400">
                                        <span class="block">Mulai: {{ $batch->start_date->format('d M Y') }}</span>
                                        <span class="block">Selesai: {{ $batch->end_date->format('d M Y') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('batches.show', $batch->slug) }}" class="border border-slate-200 text-slate-600 font-bold px-3 py-2 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                                            Detail
                                        </a>
                                        <form method="POST" action="{{ route('batches.register', $batch->slug) }}">
                                            @csrf
                                            <button type="submit" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold px-3 py-2 rounded-xl text-xs shadow-xs transition-colors">
                                                Daftar Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>
@endsection
