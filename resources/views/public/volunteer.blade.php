@extends('layouts.public')

@section('title', 'Menjadi Relawan')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Bergabung Aksi</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Menjadi Relawan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Bergabunglah bersama ratusan pemuda inspiratif lainnya untuk turun langsung memberikan solusi nyata bagi masalah kemasyarakatan.
            </p>
        </div>
    </section>

    <!-- Content & Registration Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <!-- Value Prop & Information -->
            <div class="flex flex-col gap-6">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Kenapa Bergabung?</span>
                <h2 class="font-heading font-extrabold text-3xl text-gemar-navy-950 leading-tight">Manfaat Menjadi Bagian dari Relawan Kami</h2>
                
                <div class="flex flex-col gap-6 mt-4">
                    <div class="flex gap-4">
                        <div class="bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-700 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-1">Jejaring Kepemimpinan Pemuda</h4>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Hubungkan diri Anda dengan ratusan pemuda aktif, mahasiswa dari universitas ternama, dan aktivis sosial di seluruh Indonesia.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-700 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-graduation-cap text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-1">Pelatihan & Coaching Eksklusif</h4>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Mendapat kesempatan mengikuti program sertifikasi coaching dari John C. Maxwell (Beyond Success) secara gratis khusus untuk relawan berprestasi.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="bg-gemar-gold-100 border border-gemar-gold-200 text-gemar-gold-700 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-briefcase text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-gemar-navy-950 text-base mb-1">Sertifikat & Pengakuan Resmi</h4>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Memperoleh sertifikat relawan resmi dari yayasan nasional terdaftar yang sangat berguna untuk CV kerja atau beasiswa pendidikan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm">
                <h3 class="font-heading font-bold text-gemar-navy-950 text-xl mb-6 pb-3 border-b border-slate-200"><i class="fa-solid fa-user-plus text-gemar-gold-500 mr-2"></i> Formulir Registrasi Relawan</h3>
                
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3 mb-6">
                        <i class="fa-solid fa-circle-check text-green-600 text-lg flex-shrink-0"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="/register-volunteer" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                               class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        @error('name')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                   class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                            @error('email')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="phone" id="phone" required value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                                   class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                            @error('phone')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Domisili Sekarang</label>
                        <textarea name="address" id="address" required rows="3"
                                  class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="motivation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Motivasi Bergabung</label>
                        <textarea name="motivation" id="motivation" required rows="4" placeholder="Ceritakan singkat ketertarikan Anda bergabung dengan GEMAR..."
                                  class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">{{ old('motivation') }}</textarea>
                        @error('motivation')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="cv" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Unggah Curriculum Vitae (CV) / KTP</label>
                        <input type="file" name="cv" id="cv"
                               class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block font-medium">Format: PDF, DOC, DOCX. Maksimum berkas 3 MB.</span>
                        @error('cv')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-sm transition-all shadow-md shadow-gemar-gold-500/10 mt-2">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Lamaran Relawan
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
