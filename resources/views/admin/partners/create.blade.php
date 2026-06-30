@extends('layouts.admin')

@section('page_title', 'Tambah Partner Baru')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-2xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-plus text-gemar-gold-500 mr-2"></i> Tambah Mitra / Partner</h3>
            <p class="text-xs text-slate-400 mt-1">Masukkan data instansi, organisasi, atau perusahaan mitra.</p>
        </div>

        <form action="{{ route('admin.partners.store') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Partner</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: Kemenpora RI"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('name')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="logo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Logo URL</label>
                <input type="text" name="logo" id="logo" required value="{{ old('logo') }}" placeholder="Tulis URL gambar logo di sini (Contoh: https://example.com/logo.png)..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('logo')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="website_url" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Website URL Partner (Opsional)</label>
                <input type="url" name="website_url" id="website_url" value="{{ old('website_url') }}" placeholder="https://www.nama-partner.com"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('website_url')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="is_active" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Tampil</label>
                <select name="is_active" id="is_active" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Aktif (Tampilkan di Beranda)</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Non-Aktif (Sembunyikan)</option>
                </select>
                @error('is_active')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.partners.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Partner</button>
            </div>
        </form>
    </div>
@endsection
