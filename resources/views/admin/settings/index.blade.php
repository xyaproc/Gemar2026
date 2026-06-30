@extends('layouts.admin')

@section('page_title', 'Pengaturan Profil Website')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-4xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-gears text-gemar-gold-500 mr-2"></i> Konfigurasi Sistem & Yayasan</h3>
            <p class="text-xs text-slate-400 mt-1">Ubah metadata website publik, informasi legalitas rekening bank donasi, dan integrasi peta.</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="flex flex-col gap-6">
            @csrf
            
            <!-- INFORMASI UMUM -->
            <div class="border-b border-slate-100 pb-5">
                <h4 class="font-heading font-bold text-xs text-slate-400 uppercase tracking-widest mb-4"><i class="fa-regular fa-id-card mr-1.5 text-gemar-gold-500"></i> Profil & Identitas Website</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Resmi Yayasan</label>
                        <input type="text" name="site_name" required value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tagline / Slogan</label>
                        <input type="text" name="site_tagline" required value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Logo URL (Kosongkan jika ingin memakai Default Logo)</label>
                        <input type="text" name="site_logo" value="{{ old('site_logo', $settings['site_logo'] ?? '') }}" placeholder="https://example.com/logo.png"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sejarah Singkat Yayasan</label>
                        <input type="text" name="history" required value="{{ old('history', $settings['history'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Resmi Badan Hukum</label>
                        <input type="text" name="legal_name" required value="{{ old('legal_name', $settings['legal_name'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">SK Kemenkumham</label>
                        <input type="text" name="sk_kemenkumham" required value="{{ old('sk_kemenkumham', $settings['sk_kemenkumham'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun Berdiri</label>
                        <input type="text" name="established_year" required value="{{ old('established_year', $settings['established_year'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Visi Yayasan</label>
                    <input type="text" name="vision" required value="{{ old('vision', $settings['vision'] ?? '') }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                </div>
                <div class="mt-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Misi Yayasan (Tulis setiap poin misi di baris baru / tekan Enter)</label>
                    <textarea name="mission" required rows="4" placeholder="Misi 1&#10;Misi 2&#10;Misi 3"
                              class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">{{ old('mission', $settings['mission'] ?? '') }}</textarea>
                </div>
                <div class="mt-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Ringkas (About Us)</label>
                    <textarea name="site_description" required rows="3"
                              class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                </div>
            </div>

            <!-- KONTAK & MEDSOS -->
            <div class="border-b border-slate-100 pb-5">
                <h4 class="font-heading font-bold text-xs text-slate-400 uppercase tracking-widest mb-4"><i class="fa-regular fa-address-book mr-1.5 text-gemar-gold-500"></i> Alamat & Media Sosial</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email Resmi</label>
                        <input type="email" name="email" required value="{{ old('email', $settings['email'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Telepon Kantor</label>
                        <input type="text" name="phone" required value="{{ old('phone', $settings['phone'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">No WhatsApp (Toko UMKM)</label>
                        <input type="text" name="whatsapp_number" required value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" placeholder="+62..."
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Instagram URL</label>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">YouTube URL</label>
                        <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">TikTok URL</label>
                        <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Fisik Kantor</label>
                        <textarea name="address" required rows="3"
                                  class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">{{ old('address', $settings['address'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Google Maps Embed Link (Src URL)</label>
                        <textarea name="google_maps_iframe" required rows="3" placeholder="https://www.google.com/maps/embed?pb=..."
                                  class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">{{ old('google_maps_iframe', $settings['google_maps_iframe'] ?? '') }}</textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Template Pesan WhatsApp Chat Toko</label>
                    <input type="text" name="whatsapp_text_template" required value="{{ old('whatsapp_text_template', $settings['whatsapp_text_template'] ?? '') }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    <p class="text-[9px] text-slate-400 mt-1">Gunakan placeholder `{product_name}` dan `{product_price}` yang akan otomatis diganti oleh sistem toko UMKM.</p>
                </div>
            </div>

            <!-- DETAIL TRANSFER DONASI (BANK & QRIS) -->
            <div>
                <h4 class="font-heading font-bold text-xs text-slate-400 uppercase tracking-widest mb-4"><i class="fa-solid fa-building-columns mr-1.5 text-gemar-gold-500"></i> Legalitas Rekening Donasi & QRIS</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Bank Resmi</label>
                        <input type="text" name="bank_name" required value="{{ old('bank_name', $settings['bank_name'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor Rekening</label>
                        <input type="text" name="bank_account_number" required value="{{ old('bank_account_number', $settings['bank_account_number'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Atas Nama (A/N)</label>
                        <input type="text" name="bank_account_name" required value="{{ old('bank_account_name', $settings['bank_account_name'] ?? '') }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">QRIS Image URL</label>
                    <input type="text" name="qris_image" value="{{ old('qris_image', $settings['qris_image'] ?? '') }}" placeholder="https://example.com/qris.jpg"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all shadow-inner">
                    @if(!empty($settings['qris_image']))
                        <div class="mt-2">
                            <img src="{{ $settings['qris_image'] }}" alt="QRIS saat ini" class="w-32 border border-slate-200 p-2 bg-white rounded-xl">
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <button type="submit" class="px-6 py-3 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Konfigurasi</button>
            </div>
        </form>
    </div>
@endsection
