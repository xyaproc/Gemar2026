@extends('layouts.public')

@section('title', $event->name)

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <a href="/events" class="text-gemar-gold-500 font-bold hover:text-white transition-colors text-sm"><i class="fa-solid fa-arrow-left-long mr-2"></i> Kembali ke Agenda Event</a>
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider self-start
                {{ $event->status == 'running' ? 'bg-green-500 text-white' : ($event->status == 'upcoming' ? 'bg-blue-500 text-white' : 'bg-slate-600 text-white') }}">
                Status: {{ $event->status }}
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-white">{{ $event->name }}</h1>
        </div>
    </section>

    <!-- Event Detail Content -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-16">
            
            <!-- Details Column -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                <!-- Alerts for success/errors -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if($event->photo)
                    <div class="w-full rounded-3xl overflow-hidden border border-slate-200 p-2 shadow-sm bg-slate-50">
                        <img src="{{ $event->photo }}" alt="{{ $event->name }}" class="w-full h-[350px] sm:h-[400px] object-cover rounded-2xl">
                    </div>
                @endif
                
                <div>
                    <h2 class="font-heading font-extrabold text-2xl text-gemar-navy-950 mb-4 pb-2 border-b border-slate-100">Deskripsi Kegiatan</h2>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-wrap">
                        {!! $event->description !!}
                    </div>
                </div>

                <!-- Schedule & Venue Details -->
                <div class="bg-slate-50 border border-slate-200 p-8 rounded-3xl grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-3"><i class="fa-regular fa-clock text-gemar-gold-500 mr-2"></i> Jadwal Pelaksanaan</h4>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li><strong>Mulai:</strong> {{ $event->start_date->format('d M Y - H:i') }} WIB</li>
                            <li><strong>Selesai:</strong> {{ $event->end_date->format('d M Y - H:i') }} WIB</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-3"><i class="fa-solid fa-location-dot text-gemar-gold-500 mr-2"></i> Lokasi / Tempat</h4>
                        <p class="text-sm text-slate-600">
                            {{ $event->location }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Registration Column -->
            <div class="lg:col-span-1">
                @if($event->status === 'finished')
                    <!-- Event Finished -->
                    <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm text-center flex flex-col gap-4">
                        <i class="fa-solid fa-calendar-xmark text-4xl text-slate-400 mb-2"></i>
                        <h3 class="font-heading font-bold text-gemar-navy-950 text-xl">Pendaftaran Ditutup</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Kegiatan ini telah selesai dilaksanakan pada {{ $event->end_date->format('d F Y') }}. Terima kasih atas partisipasi Anda.
                        </p>
                        <a href="/events" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold py-3 rounded-xl text-sm transition-all mt-4">
                            Lihat Event Lainnya
                        </a>
                    </div>
                @else
                    <!-- Registration Form Card -->
                    <div class="bg-slate-50 border border-gemar-navy-900/10 rounded-3xl p-8 shadow-sm flex flex-col gap-6 sticky top-28">
                        @if(!auth()->check())
                            <!-- Not Logged In -->
                            <div class="text-center py-6 flex flex-col gap-4">
                                <div class="w-16 h-16 bg-gemar-gold-50 text-gemar-gold-500 rounded-full flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fa-solid fa-user-shield text-2xl"></i>
                                </div>
                                <h3 class="font-heading font-bold text-gemar-navy-950 text-lg">Keanggotaan Diperlukan</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Pendaftaran event ini terbatas untuk member aktif GEMAR Indonesia. Silakan buat akun dan daftarkan diri sebagai member terlebih dahulu.
                                </p>
                                <a href="{{ route('member.register') }}" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-center text-xs transition-all shadow-md shadow-gemar-gold-500/10 mt-2">
                                    <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk / Daftar Member
                                </a>
                            </div>
                        @elseif(!auth()->user()->member)
                            <!-- Profile Not Registered -->
                            <div class="text-center py-6 flex flex-col gap-4">
                                <div class="w-16 h-16 bg-gemar-gold-50 text-gemar-gold-500 rounded-full flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fa-solid fa-id-card-clip text-2xl"></i>
                                </div>
                                <h3 class="font-heading font-bold text-gemar-navy-950 text-lg">Lengkapi Profil Member</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Anda belum melengkapi profil pendaftaran member GEMAR. Silakan isi berkas registrasi member untuk melanjutkan.
                                </p>
                                <a href="{{ route('member.register') }}" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-center text-xs transition-all shadow-md shadow-gemar-gold-500/10 mt-2">
                                    <i class="fa-solid fa-user-pen mr-1.5"></i> Lengkapi Pendaftaran Member
                                </a>
                            </div>
                        @elseif(auth()->user()->member->status === 'pending')
                            <!-- Status Pending -->
                            <div class="text-center py-6 flex flex-col gap-4">
                                <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fa-solid fa-hourglass-half text-2xl animate-pulse"></i>
                                </div>
                                <h3 class="font-heading font-bold text-gemar-navy-950 text-lg">Menunggu Verifikasi</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Pendaftaran member Anda sedang diproses oleh admin. Silakan cek berkala hingga status pendaftaran Anda disetujui.
                                </p>
                                <a href="{{ route('member.status') }}" class="w-full border border-slate-200 text-slate-650 bg-white hover:bg-slate-50 font-bold py-3.5 rounded-xl text-center text-xs transition-all mt-2">
                                    <i class="fa-solid fa-circle-info mr-1.5"></i> Cek Status Member
                                </a>
                            </div>
                        @elseif(auth()->user()->member->status === 'rejected')
                            <!-- Status Rejected -->
                            <div class="text-center py-6 flex flex-col gap-4">
                                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                                </div>
                                <h3 class="font-heading font-bold text-gemar-navy-950 text-lg">Pendaftaran Ditolak</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Persyaratan member Anda ditolak. Silakan ajukan ulang dengan berkas/link yang benar.
                                </p>
                                <a href="{{ route('member.register') }}" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 rounded-xl text-center text-xs transition-all shadow-md mt-2">
                                    <i class="fa-solid fa-rotate-left mr-1.5"></i> Daftar Ulang Member
                                </a>
                            </div>
                        @else
                            <!-- Approved Member (Form Prefilled & Enabled) -->
                            <div>
                                <h3 class="font-heading font-bold text-gemar-navy-950 text-xl"><i class="fa-solid fa-signature text-gemar-gold-500 mr-2"></i> Registrasi Peserta</h3>
                                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-1">Keanggotaan Aktif</p>
                            </div>
                            
                            <form action="/events/{{ $event->slug }}/register" method="POST" class="flex flex-col gap-4">
                                @csrf
                                
                                <div>
                                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" required readonly value="{{ auth()->user()->member->full_name }}"
                                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-650 cursor-not-allowed">
                                    @error('name')
                                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                                    <input type="email" name="email" id="email" required readonly value="{{ auth()->user()->email }}"
                                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-650 cursor-not-allowed">
                                    @error('email')
                                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp</label>
                                    <input type="text" name="phone" id="phone" required readonly value="{{ auth()->user()->member->phone }}"
                                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-650 cursor-not-allowed">
                                    @error('phone')
                                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="organization" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Asal Instansi / Sekolah</label>
                                    <input type="text" name="organization" id="organization" readonly value="{{ auth()->user()->member->institution }}"
                                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-650 cursor-not-allowed">
                                    @error('organization')
                                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-sm transition-all shadow-md shadow-gemar-gold-500/10 mt-2">
                                    <i class="fa-solid fa-paper-plane mr-1.5"></i> Konfirmasi Pendaftaran
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </section>
@endsection
