@extends('layouts.public')

@section('title', $campaign->title)

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <a href="/campaigns" class="text-gemar-gold-500 font-bold hover:text-white transition-colors text-sm"><i class="fa-solid fa-arrow-left-long mr-2"></i> Kembali ke Semua Campaign</a>
            <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-white leading-tight max-w-4xl">{{ $campaign->title }}</h1>
        </div>
    </section>

    <!-- Campaign Details Content -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-16">
            
            <!-- Description Column -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                @if($campaign->photo)
                    <div class="w-full rounded-3xl overflow-hidden border border-slate-200 p-2 shadow-sm bg-slate-50">
                        <img src="{{ $campaign->photo }}" alt="{{ $campaign->title }}" class="w-full max-h-[400px] object-cover rounded-2xl">
                    </div>
                @endif
                
                <div>
                    <h2 class="font-heading font-extrabold text-2xl text-gemar-navy-950 mb-4 pb-2 border-b border-slate-100">Deskripsi Campaign</h2>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-wrap">
                        {!! $campaign->description !!}
                    </div>
                </div>
            </div>

            <!-- Campaign Stats Box Sidebar -->
            <div class="lg:col-span-1">
                @php
                    $percentage = $campaign->target_amount > 0 ? min(round(($campaign->raised_amount / $campaign->target_amount) * 100), 100) : 0;
                @endphp
                
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm flex flex-col gap-6 sticky top-28">
                    <h3 class="font-heading font-bold text-gemar-navy-950 text-xl border-b border-slate-200 pb-3"><i class="fa-solid fa-chart-pie text-gemar-gold-500 mr-2"></i> Status Dana</h3>
                    
                    <div class="flex flex-col gap-4">
                        <div class="flex justify-between items-center text-sm font-bold">
                            <span class="text-slate-400 font-medium">Terkumpul:</span>
                            <span class="text-gemar-navy-950 text-lg font-extrabold">Rp {{ number_format($campaign->raised_amount, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-gemar-gold-500 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>

                        <div class="flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-400 font-medium">Target:</span>
                            <span class="text-slate-600">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-400 font-medium">Persentase:</span>
                            <span class="text-gemar-gold-700">{{ $percentage }}% Terpenuhi</span>
                        </div>

                        <div class="flex justify-between items-center text-xs font-bold border-t border-slate-200 pt-4">
                            <span class="text-slate-400 font-medium">Batas Waktu:</span>
                            <span class="text-slate-600">{{ $campaign->end_date ? $campaign->end_date->format('d M Y') : 'Selamanya' }}</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-slate-200 pt-6 flex flex-col gap-4">
                        <a href="/campaigns#confirm-form-section" class="text-center bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-sm transition-all shadow-md shadow-gemar-gold-500/10">
                            <i class="fa-solid fa-circle-check mr-1.5"></i> Konfirmasi Donasi Sekarang
                        </a>
                        <p class="text-[10px] text-slate-400 leading-normal text-center">
                            Harap lakukan transfer terlebih dahulu ke rekening Bank Mega resmi yayasan sebelum menekan tombol konfirmasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
