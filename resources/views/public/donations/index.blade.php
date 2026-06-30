@extends('layouts.public')

@section('title', 'Donasi & Campaign')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Aksi Berbagi</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Campaign & Konfirmasi Donasi</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Salurkan donasi Anda untuk mensponsori program-program kepemudaan, pendidikan, dan penanggulangan sosial di lapangan.
            </p>
        </div>
    </section>

    <!-- Campaigns Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading font-extrabold text-2xl text-gemar-navy-950 mb-12 border-b border-slate-100 pb-4"><i class="fa-solid fa-hand-holding-heart text-gemar-gold-500 mr-2"></i> Campaign Aktif</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($campaigns as $campaign)
                    @php
                        $percentage = $campaign->target_amount > 0 ? min(round(($campaign->raised_amount / $campaign->target_amount) * 100), 100) : 0;
                    @endphp
                    <div class="bg-slate-50 border border-slate-100 hover:border-gemar-gold-200 rounded-3xl overflow-hidden flex flex-col justify-between h-full shadow-sm hover:shadow-md transition-all">
                        <div>
                            <div class="relative h-48 bg-gemar-navy-950">
                                <img src="{{ $campaign->photo ?? 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                                <div class="absolute bottom-4 left-4 bg-gemar-gold-500 text-gemar-navy-950 text-xs font-black px-3 py-1 rounded-full uppercase">
                                    Active
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="font-heading font-bold text-lg text-gemar-navy-950 mb-2 leading-snug hover:text-gemar-gold-600 transition-colors">
                                    <a href="/campaigns/{{ $campaign->slug }}">{{ $campaign->title }}</a>
                                </h3>
                                <p class="text-slate-500 text-xs leading-relaxed">
                                    {{ Str::limit($campaign->description, 100) }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 border-t border-slate-200">
                            <!-- Progress Bar -->
                            <div class="flex justify-between items-center text-xs font-bold mb-1">
                                <span class="text-gemar-navy-900">Rp {{ number_format($campaign->raised_amount, 0, ',', '.') }}</span>
                                <span class="text-slate-400">{{ $percentage }}%</span>
                            </div>
                            <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden mb-4">
                                <div class="bg-gemar-gold-500 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-slate-400 uppercase font-bold mb-4">
                                <span>Target: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                                <span>{{ $campaign->end_date ? $campaign->end_date->diffForHumans() : 'Selamanya' }}</span>
                            </div>

                            <a href="/campaigns/{{ $campaign->slug }}" class="block text-center bg-gemar-navy-950 hover:bg-gemar-gold-500 hover:text-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs tracking-wider uppercase transition-all">
                                Donasikan Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 bg-slate-50 border border-slate-100 rounded-3xl">
                        <i class="fa-solid fa-heart-crack text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500">Saat ini belum ada program campaign aktif.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bank Details & QRIS info -->
    <section class="py-24 bg-slate-50 border-y border-slate-150">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Instructions -->
            <div class="flex flex-col gap-6">
                <span class="text-gemar-gold-600 font-heading font-extrabold uppercase tracking-widest text-sm">Metode Transaksi</span>
                <h2 class="font-heading font-extrabold text-3xl text-gemar-navy-950">Cara Melakukan Donasi</h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    Anda dapat menyalurkan donasi melalui Transfer Bank ke Rekening Resmi Yayasan GEMAR atau melakukan scan pada kode QRIS di samping.
                </p>
                <div class="bg-white border border-slate-200 p-6 rounded-3xl flex gap-4 items-center">
                    <div class="bg-gemar-navy-950 text-gemar-gold-500 w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-building-columns text-xl"></i>
                    </div>
                    <div>
                        <span class="text-slate-400 text-xs block font-bold uppercase tracking-wider">Rekening Resmi</span>
                        <strong class="text-gemar-navy-950 text-base font-mono block select-all">01.069.0016.000057</strong>
                        <span class="text-slate-600 text-xs">Bank Mega a/n <strong>Generasi Emas Berkarya</strong></span>
                    </div>
                </div>
            </div>

            <!-- QRIS Card Display -->
            <div class="flex justify-center">
                <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm text-center max-w-sm w-full flex flex-col gap-6">
                    <h3 class="font-heading font-bold text-gemar-navy-950 text-lg border-b border-slate-100 pb-3"><i class="fa-solid fa-qrcode text-gemar-gold-500 mr-2"></i> Scan QRIS GEMAR</h3>
                    <div class="bg-slate-50 border border-dashed border-slate-200 p-4 rounded-2xl w-56 h-56 mx-auto flex items-center justify-center">
                        <!-- Simulated QRIS using SVG -->
                        <svg class="w-full h-full text-slate-700" viewBox="0 0 100 100">
                            <rect width="100" height="100" fill="white"/>
                            <!-- Outer squares -->
                            <rect x="5" y="5" width="25" height="25" fill="currentColor"/>
                            <rect x="8" y="8" width="19" height="19" fill="white"/>
                            <rect x="12" y="12" width="11" height="11" fill="currentColor"/>
                            
                            <rect x="70" y="5" width="25" height="25" fill="currentColor"/>
                            <rect x="73" y="8" width="19" height="19" fill="white"/>
                            <rect x="77" y="12" width="11" height="11" fill="currentColor"/>
                            
                            <rect x="5" y="70" width="25" height="25" fill="currentColor"/>
                            <rect x="8" y="73" width="19" height="19" fill="white"/>
                            <rect x="12" y="77" width="11" height="11" fill="currentColor"/>
                            
                            <!-- Random QR elements -->
                            <rect x="35" y="15" width="5" height="15" fill="currentColor"/>
                            <rect x="45" y="5" width="15" height="5" fill="currentColor"/>
                            <rect x="35" y="35" width="10" height="10" fill="currentColor"/>
                            <rect x="50" y="30" width="15" height="15" fill="currentColor"/>
                            <rect x="15" y="35" width="15" height="5" fill="currentColor"/>
                            
                            <rect x="75" y="35" width="15" height="15" fill="currentColor"/>
                            <rect x="35" y="55" width="25" height="5" fill="currentColor"/>
                            <rect x="50" y="75" width="15" height="15" fill="currentColor"/>
                            <rect x="75" y="75" width="10" height="10" fill="currentColor"/>
                            <rect x="80" y="55" width="5" height="15" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="text-xs text-slate-400 font-medium">Bisa di-scan menggunakan E-Wallet & Mobile Banking apa saja.</span>
                </div>
            </div>

        </div>
    </section>

    <!-- Donation Confirmation Form Section -->
    <section class="py-24 bg-white" id="confirm-form-section">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm">
            <div class="text-center mb-10 flex flex-col gap-2">
                <h3 class="font-heading font-extrabold text-2xl text-gemar-navy-950"><i class="fa-solid fa-receipt text-gemar-gold-500 mr-2"></i> Form Konfirmasi Donasi</h3>
                <p class="text-xs text-slate-500 leading-relaxed max-w-md mx-auto">
                    Jika Anda sudah melakukan transfer atau scan QRIS, harap isi formulir di bawah agar donasi Anda segera diverifikasi oleh tim keuangan kami.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3 mb-8">
                    <i class="fa-solid fa-circle-check text-green-600 text-lg flex-shrink-0"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <form action="/confirm-donation" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @csrf
                
                <!-- Choose Campaign -->
                <div class="sm:col-span-2">
                    <label for="campaign_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Program Campaign Donasi</label>
                    <select name="campaign_id" id="campaign_id" class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        <option value="">-- Donasi Umum (Tidak terikat campaign) --</option>
                        @foreach($campaigns as $camp)
                            <option value="{{ $camp->id }}" {{ old('campaign_id') == $camp->id ? 'selected' : '' }}>{{ $camp->title }}</option>
                        @endforeach
                    </select>
                    @error('campaign_id')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="contributor_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Donatur</label>
                    <input type="text" name="contributor_name" id="contributor_name" required value="{{ old('contributor_name') }}" placeholder="Contoh: Rian Hidayat atau Anonim"
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                    @error('contributor_name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="contributor_email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                    <input type="email" name="contributor_email" id="contributor_email" required value="{{ old('contributor_email') }}"
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                    @error('contributor_email')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="contributor_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="contributor_phone" id="contributor_phone" required value="{{ old('contributor_phone') }}" placeholder="08xxxxxxxxxx"
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                    @error('contributor_phone')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jumlah Donasi (Nominal Rp)</label>
                    <input type="number" name="amount" id="amount" required min="1000" value="{{ old('amount') }}" placeholder="Contoh: 100000"
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                    @error('amount')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="payment_method" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Metode Donasi</label>
                    <select name="payment_method" id="payment_method" required class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>Scan QRIS</option>
                    </select>
                    @error('payment_method')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="bank_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Bank Pengirim / E-Wallet</label>
                    <input type="text" name="bank_name" id="bank_name" required value="{{ old('bank_name') }}" placeholder="Contoh: BCA, Mandiri, Gopay, OVO"
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                    @error('bank_name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="proof_of_payment" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Unggah Bukti Transfer / Pembayaran</label>
                    <input type="file" name="proof_of_payment" id="proof_of_payment" required
                           class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all">
                    <span class="text-[10px] text-slate-400 mt-1 block">Format: JPG, PNG, JPEG. Maksimum berkas 2 MB.</span>
                    @error('proof_of_payment')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sm:col-span-2 mt-4">
                    <button type="submit" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-2xl text-sm transition-all shadow-md shadow-gemar-gold-500/10 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-check text-base"></i> Kirim Konfirmasi Donasi
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
