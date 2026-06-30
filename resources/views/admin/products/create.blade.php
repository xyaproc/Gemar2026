@extends('layouts.admin')

@section('page_title', 'Tambah Produk Baru')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-plus text-gemar-gold-500 mr-2"></i> Tambah Produk Binaan UMKM</h3>
            <p class="text-xs text-slate-400 mt-1">Masukkan rincian produk kerajinan atau cinderamata.</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Produk</label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: Kaos Official GEMAR"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Harga Produk (Nominal Rp)</label>
                    <input type="number" name="price" id="price" required min="0" value="{{ old('price', 0) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('price')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Singkat Produk</label>
                <textarea name="description" id="description" required rows="4" placeholder="Tulis bahan, ukuran, dan kegunaan produk..."
                          class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="is_active" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Produk</label>
                    <select name="is_active" id="is_active" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="1" {{ old('is_active') === '1' ? 'selected' : '' }}>Aktif (Tampil di Toko)</option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Non-Aktif (Sembunyikan)</option>
                    </select>
                    @error('is_active')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Unggah Foto Produk (File) atau Tulis URL Gambar</label>
                    <input type="file" name="photo" id="photo" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all shadow-inner mb-2">
                    <input type="text" name="photo_url" placeholder="http://atau tulis URL gambar eksternal di sini..."
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Produk</button>
            </div>
        </form>
    </div>
@endsection
