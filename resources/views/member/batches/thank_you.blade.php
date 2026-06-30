@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil')

@section('content')
    <section class="py-24 bg-slate-50 min-h-[70vh] flex items-center justify-center">
        <div class="max-w-xl w-full mx-auto px-4 sm:px-6">
            <div class="bg-white border border-slate-200 rounded-3xl p-8 sm:p-12 shadow-md text-center flex flex-col items-center gap-6">
                <!-- Animated Icon Wrapper -->
                <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-circle-check text-4xl"></i>
                </div>

                <div class="flex flex-col gap-2">
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-gemar-navy-950">Terima Kasih Sudah Registrasi!</h1>
                    <p class="text-xs uppercase font-extrabold tracking-widest text-gemar-gold-500">Pendaftaran Anda Berhasil</p>
                </div>

                <p class="text-slate-550 text-sm leading-relaxed max-w-sm">
                    Anda telah sukses mendaftar di program kelas belajar <strong class="text-slate-800">{{ $batch->name }}</strong>. 
                    Silakan bergabung ke grup koordinasi WhatsApp peserta di bawah ini untuk mendapatkan pengumuman dan tautan Zoom kelas belajar.
                </p>

                <!-- Action Button for WhatsApp -->
                <a href="{{ $whatsappGroupLink }}" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl text-center text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-green-600/20 hover:shadow-xl mt-4">
                    <i class="fa-brands fa-whatsapp text-lg"></i> Gabung Grup WhatsApp Kelas
                </a>

                <div class="h-px bg-slate-100 w-full my-2"></div>

                <div class="flex flex-col sm:flex-row gap-3 w-full">
                    <a href="{{ route('batches.show', $batch->slug) }}" class="flex-1 bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold py-3 rounded-xl text-xs transition-all shadow-sm">
                        <i class="fa-solid fa-book-open mr-1.5"></i> Masuk Detail Kelas
                    </a>
                    <a href="{{ route('member.dashboard') }}" class="flex-1 border border-slate-200 text-slate-650 bg-white hover:bg-slate-50 font-bold py-3 rounded-xl text-xs transition-all">
                        <i class="fa-solid fa-gauge-high mr-1.5"></i> Dashboard Member
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
