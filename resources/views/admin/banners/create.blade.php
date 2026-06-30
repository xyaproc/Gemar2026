@extends('layouts.admin')

@section('page_title', 'Tambah Banner Baru')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-plus text-gemar-gold-500 mr-2"></i> Tambah Slide Banner Baru</h3>
            <p class="text-xs text-slate-400 mt-1">Masukkan rincian slide promosi, promosi event, atau promosi donasi.</p>
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf
            
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Utama Banner (Header 1)</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}" placeholder="Tulis judul utama slide..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('title')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="subtitle" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sub Judul Banner (Keterangan Singkat)</label>
                <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle') }}" placeholder="Tulis rincian penjelas..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('subtitle')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih File Gambar (File) atau Tulis URL Gambar</label>
                    <input type="file" name="image" id="image" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all shadow-inner mb-2">
                    <input type="text" name="image_url" id="image_url" value="{{ old('image_url') }}" placeholder="http://atau tulis URL gambar eksternal di sini..."
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('image')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                    @error('image_url')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="order" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Urutan Tampil (No)</label>
                        <input type="number" name="order" id="order" required min="1" value="{{ old('order', 1) }}"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        @error('order')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="is_active" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Tampil</label>
                        <select name="is_active" id="is_active" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Aktif (Tampil)</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Non-Aktif (Sembunyikan)</option>
                        </select>
                        @error('is_active')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-slate-100">
                <div>
                    <label for="cta_text" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Teks Tombol CTA (Call to Action)</label>
                    <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text') }}" placeholder="Contoh: Gabung Relawan / Bantu Donasi"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('cta_text')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="cta_link" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">URL Rujukan Tombol (CTA Link)</label>
                    <input type="text" name="cta_link" id="cta_link" value="{{ old('cta_link') }}" placeholder="Contoh: /register-volunteer atau /campaigns"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('cta_link')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Banner</button>
            </div>
        </form>
    </div>
@endsection
