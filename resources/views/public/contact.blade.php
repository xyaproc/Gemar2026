@extends('layouts.public')

@section('title', 'Hubungi Kami')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Hubungi Kami</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Kontak Yayasan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Ada pertanyaan, tawaran kemitraan, atau ingin berkunjung ke sekretariat kami? Silakan hubungi kami melalui saluran berikut.
            </p>
        </div>
    </section>

    <!-- Contact Details & Map -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-16 items-start">
            
            <!-- Cards list (Left 1 column) -->
            <div class="lg:col-span-1 flex flex-col gap-6">
                <!-- Address -->
                <div class="bg-slate-50 border border-slate-200 p-6 rounded-3xl flex gap-4 shadow-sm">
                    <div class="bg-gemar-navy-950 text-gemar-gold-500 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-location-dot text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Alamat Kantor</span>
                        <p class="text-sm text-slate-700 leading-relaxed font-semibold">
                            {{ $address ?? 'Jakarta, Indonesia' }}
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="bg-slate-50 border border-slate-200 p-6 rounded-3xl flex gap-4 shadow-sm">
                    <div class="bg-gemar-navy-950 text-gemar-gold-500 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-phone text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Telepon & WhatsApp</span>
                        <p class="text-sm text-slate-700 leading-relaxed font-semibold">
                            {{ $phone ?? '+62 821-1234-5678' }}
                        </p>
                    </div>
                </div>

                <!-- Email -->
                <div class="bg-slate-50 border border-slate-200 p-6 rounded-3xl flex gap-4 shadow-sm">
                    <div class="bg-gemar-navy-950 text-gemar-gold-500 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-envelope text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Email Resmi</span>
                        <p class="text-sm text-slate-700 leading-relaxed font-semibold">
                            {{ $email ?? 'info@generasiemasberkarya.org' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Map Iframe (Right 2 columns) -->
            <div class="lg:col-span-2">
                <div class="w-full bg-slate-100 rounded-3xl overflow-hidden border border-slate-200 p-2 shadow-sm">
                    @if($map)
                        <iframe src="{{ $map }}" 
                                class="w-full h-[350px] sm:h-[400px] border-0 rounded-2xl" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @else
                        <!-- fallback mockup box if map link is not stored -->
                        <div class="w-full h-[350px] sm:h-[400px] bg-slate-200 rounded-2xl flex flex-col items-center justify-center text-slate-400 gap-2">
                            <i class="fa-solid fa-map-location-dot text-4xl mb-2 text-slate-300"></i>
                            <span class="text-sm font-semibold">Peta Lokasi Kantor Tidak Tersedia.</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </section>
@endsection
