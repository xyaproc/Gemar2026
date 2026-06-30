@extends('layouts.public')

@section('title', 'Status Verifikasi Member')

@section('content')
    <div class="min-h-screen bg-slate-50 py-20 flex items-center justify-center">
        <div class="max-w-xl w-full px-4">
            
            @if($member->status === 'pending')
                <!-- PENDING STATUS CARD -->
                <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-md text-center flex flex-col items-center gap-6">
                    <div class="w-20 h-20 bg-amber-50 border border-amber-100 rounded-3xl text-amber-500 flex items-center justify-center animate-pulse">
                        <i class="fa-solid fa-hourglass-half text-4xl"></i>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <span class="text-xs uppercase font-extrabold tracking-widest text-amber-600 font-heading">Proses Verifikasi</span>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-800">Pendaftaran Menunggu Verifikasi</h2>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed max-w-md mx-auto">
                            Halo <strong>{{ $member->full_name }}</strong>, data Anda berhasil kami simpan. Tim administrasi Yayasan GEMAR sedang melakukan verifikasi manual berkas Anda.
                        </p>
                    </div>

                    <!-- Progress Indicator -->
                    <div class="w-full max-w-sm flex items-center gap-2 bg-slate-50 rounded-2xl p-4 border border-slate-100 mt-2">
                        <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0 text-xs font-bold">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="h-0.5 bg-green-300 flex-grow"></div>
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0 text-xs font-bold animate-bounce">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="h-0.5 bg-slate-200 flex-grow"></div>
                        <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center flex-shrink-0 text-xs font-bold">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                    </div>

                    <div class="bg-amber-50/50 border border-amber-150 rounded-2xl p-4 text-left text-xs text-amber-800 leading-relaxed">
                        <i class="fa-solid fa-circle-info mr-1 text-amber-600"></i> Verifikasi manual ini membutuhkan waktu <strong>1 x 24 jam</strong>. Kami akan segera memperbarui halaman ini jika status pendaftaran Anda berubah.
                    </div>

                    <div class="flex items-center gap-4 w-full mt-2">
                        <a href="/" class="w-full border border-slate-200 text-slate-600 font-bold py-3 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                            <i class="fa-solid fa-house mr-1"></i> Kembali Ke Beranda
                        </a>
                    </div>
                </div>

            @elseif($member->status === 'rejected')
                <!-- REJECTED STATUS CARD -->
                <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-md text-center flex flex-col items-center gap-6">
                    <div class="w-20 h-20 bg-red-50 border border-red-100 rounded-3xl text-red-500 flex items-center justify-center">
                        <i class="fa-solid fa-circle-xmark text-4xl"></i>
                    </div>

                    <div class="flex flex-col gap-2">
                        <span class="text-xs uppercase font-extrabold tracking-widest text-red-600 font-heading">Verifikasi Ditolak</span>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-800">Maaf, Pendaftaran Anda Ditolak</h2>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Mohon maaf, pengajuan keanggotaan atas nama <strong>{{ $member->full_name }}</strong> belum dapat disetujui oleh tim admin.
                        </p>
                    </div>

                    <!-- Rejection Reason -->
                    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 text-left w-full">
                        <span class="text-[10px] uppercase font-bold text-red-800 block mb-1 tracking-wider">Catatan Alasan Admin:</span>
                        <p class="text-xs text-red-700 leading-relaxed font-semibold">
                            "{{ $member->admin_notes ?? 'Terdapat data atau berkas bukti yang kurang valid/tidak terbaca.' }}"
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3 w-full mt-2">
                        <a href="{{ route('member.register') }}" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-xs shadow-md shadow-gemar-gold-500/10 transition-colors">
                            <i class="fa-solid fa-rotate-left mr-1"></i> Perbaiki & Daftar Ulang
                        </a>
                        <a href="/" class="w-full border border-slate-200 text-slate-600 font-bold py-3.5 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                            Kembali Ke Beranda
                        </a>
                    </div>
                </div>

            @else
                <!-- APPROVED FALLBACK (Normally redirected to dashboard) -->
                <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-md text-center flex flex-col items-center gap-6">
                    <div class="w-20 h-20 bg-green-50 border border-green-100 rounded-3xl text-green-500 flex items-center justify-center">
                        <i class="fa-solid fa-circle-check text-4xl"></i>
                    </div>

                    <div class="flex flex-col gap-2">
                        <span class="text-xs uppercase font-extrabold tracking-widest text-green-600 font-heading">Verifikasi Berhasil</span>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-800">Akun Member Anda Aktif</h2>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Selamat! Akun member atas nama <strong>{{ $member->full_name }}</strong> sudah disetujui.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 w-full mt-2">
                        <a href="{{ $whatsappGroupLink }}" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl text-xs shadow-md transition-colors flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Gabung Grup WhatsApp Resmi
                        </a>
                        <a href="{{ route('member.dashboard') }}" class="w-full bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold py-3.5 rounded-xl text-xs transition-colors">
                            Masuk Ke Member Dashboard
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
