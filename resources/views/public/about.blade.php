@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="absolute right-0 bottom-0 w-96 h-96 rounded-full bg-gemar-gold-500/5 blur-3xl z-0"></div>
        
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Profil Yayasan</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Tentang Yayasan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Mengenal lebih dekat visi, misi, sejarah pendirian, dan struktur kepengurusan Generasi Emas Berkarya.
            </p>
        </div>
    </section>

    <!-- History & Profile -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="flex flex-col gap-6">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Sejarah Kami</span>
                <h2 class="font-heading font-extrabold text-3xl text-gemar-navy-950">Sejarah Pendirian & Latar Belakang</h2>
                <div class="text-slate-600 space-y-4 text-sm sm:text-base leading-relaxed">
                    <p>
                        {{ $history ?? 'Didirikan pada tahun 2021 sebagai wadah kolaborasi anak muda Indonesia yang aktif, kreatif, dan memiliki kesadaran sosial tinggi dalam menghadapi fenomena bonus demografi.' }}
                    </p>
                    <p>
                        Dengan besarnya potensi pemuda Indonesia saat ini, GEMAR percaya bahwa bimbingan karakter, keterampilan karya diri, dan rasa tanggung jawab sosial adalah modal krusial untuk melahirkan para pemimpin bangsa yang tangguh dan bijak di masa depan.
                    </p>
                    <p>
                        Melalui berbagai forum kepemimpinan, kepenulisan buku antologi inspiratif, serta aksi pengabdian langsung di lapangan, GEMAR terus bergerak memperluas jangkauan kebermanfaatannya ke seluruh penjuru Indonesia.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -inset-4 bg-gemar-navy-100 rounded-3xl rotate-2"></div>
                <div class="relative bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-md">
                    <h3 class="font-heading font-bold text-gemar-navy-950 text-xl mb-4 border-b border-slate-200 pb-2"><i class="fa-solid fa-scale-balanced text-gemar-gold-500 mr-2"></i> Legalitas Organisasi</h3>
                    <ul class="space-y-3.5 text-sm">
                        <li class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 font-medium">Nama Resmi:</span>
                            <span class="font-semibold text-gemar-navy-900">{{ $legalName }}</span>
                        </li>
                        <li class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 font-medium">SK Kemenkumham:</span>
                            <span class="font-semibold text-gemar-navy-900">{{ $skKemenkumham }}</span>
                        </li>
                        <li class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 font-medium">Tahun Berdiri:</span>
                            <span class="font-semibold text-gemar-navy-900">{{ $establishedYear }}</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-slate-400 font-medium">Rekening Donasi:</span>
                            <span class="font-semibold text-gemar-navy-900">{{ $bankName }} a/n {{ $bankAccountName }} ({{ $bankAccountNumber }})</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-24 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 flex flex-col gap-4">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Arah & Landasan</span>
                <h2 class="font-heading font-extrabold text-3xl text-gemar-navy-950">Visi dan Misi Yayasan</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Visi Card -->
                <div class="lg:col-span-1 bg-white border border-slate-100 p-8 rounded-3xl shadow-sm flex flex-col gap-6">
                    <div class="w-14 h-14 bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-600 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-eye text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-gemar-navy-950 text-xl mb-3">Visi</h3>
                        <p class="text-slate-600 text-sm leading-relaxed font-semibold">
                            "{{ $vision }}"
                        </p>
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="lg:col-span-2 bg-white border border-slate-100 p-8 rounded-3xl shadow-sm flex flex-col gap-6">
                    <div class="w-14 h-14 bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-600 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-bullseye text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-gemar-navy-950 text-xl mb-4">Misi Organisasi</h3>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-600">
                            @foreach($missions as $index => $mission)
                                <li class="flex items-start gap-3">
                                    <span class="bg-gemar-gold-100 text-gemar-gold-700 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0">{{ $index + 1 }}</span>
                                    <span class="leading-relaxed">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Organization Structure Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 flex flex-col gap-4">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Struktur Organisasi</span>
                <h2 class="font-heading font-extrabold text-3xl text-gemar-navy-950">Tim Inti Yayasan GEMAR</h2>
                <p class="text-slate-500">
                    Pengurus harian dan dewan penasihat yang menggerakkan roda yayasan GEMAR Indonesia.
                </p>
            </div>

            <!-- Organigram Grid -->
            <div class="flex flex-col gap-16 items-center">
                <!-- Founder / Board level -->
                @if($founders->count() > 0)
                    <div class="flex flex-wrap justify-center gap-8">
                        @foreach($founders as $founder)
                            <div class="bg-slate-50 border border-gemar-gold-300 hover:border-gemar-gold-400 p-6 rounded-3xl shadow-sm text-center w-64 group transition-all">
                                <div class="w-24 h-24 rounded-full overflow-hidden mx-auto mb-4 border-2 border-gemar-gold-500">
                                    <img src="{{ $founder->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=200' }}" alt="{{ $founder->name }}" class="w-full h-full object-cover">
                                </div>
                                <h4 class="font-heading font-extrabold text-gemar-navy-950 text-base mb-1">{{ $founder->name }}</h4>
                                <span class="text-xs text-gemar-gold-700 uppercase font-bold tracking-wider">{{ $founder->position }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($boardMembers->count() > 0)
                    <div class="hidden lg:block w-3/4 h-px bg-slate-200 -my-8"></div>
                    <div class="flex flex-wrap justify-center gap-8">
                        @foreach($boardMembers as $board)
                            <div class="bg-slate-50 border border-slate-200 hover:border-slate-300 p-6 rounded-3xl shadow-sm text-center w-60 group transition-all">
                                <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border border-slate-300">
                                    <img src="{{ $board->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=200' }}" alt="{{ $board->name }}" class="w-full h-full object-cover">
                                </div>
                                <h4 class="font-heading font-bold text-gemar-navy-950 text-sm mb-1">{{ $board->name }}</h4>
                                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-450">{{ $board->position }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($staffMembers->count() > 0)
                    <div class="hidden lg:block w-3/4 h-px bg-slate-200 -my-8"></div>
                    <!-- Division leads -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 w-full max-w-5xl">
                        @foreach($staffMembers as $staff)
                            <div class="bg-slate-50 border border-slate-200 hover:border-slate-300 p-6 rounded-3xl shadow-sm text-center group transition-all">
                                <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border border-slate-300">
                                    <img src="{{ $staff->photo ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=200' }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                                </div>
                                <h4 class="font-heading font-bold text-gemar-navy-950 text-sm mb-1">{{ $staff->name }}</h4>
                                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">{{ $staff->position }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
