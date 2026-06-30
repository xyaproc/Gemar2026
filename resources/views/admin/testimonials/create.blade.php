@extends('layouts.admin')

@section('page_title', 'Tambah Testimoni Baru')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-2xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-plus text-gemar-gold-500 mr-2"></i> Tambah Testimoni</h3>
            <p class="text-xs text-slate-400 mt-1">Masukkan data pemberi testimoni serta kutipan kata-katanya.</p>
        </div>

        <form action="{{ route('admin.testimonials.store') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="client_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Donatur / Klien</label>
                    <input type="text" name="client_name" id="client_name" required value="{{ old('client_name') }}" placeholder="Contoh: Rian Hidayat"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('client_name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="role_or_title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jabatan / Peran</label>
                    <input type="text" name="role_or_title" id="role_or_title" value="{{ old('role_or_title') }}" placeholder="Contoh: Alumni Forum Batch 2"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('role_or_title')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="quote" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kutipan Testimoni (Quote)</label>
                <textarea name="quote" id="quote" required rows="4" placeholder="Ketik apa saja masukan positif mereka terhadap GEMAR..."
                          class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">{{ old('quote') }}</textarea>
                @error('quote')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Foto URL</label>
                    <input type="text" name="photo" id="photo" value="{{ old('photo') }}" placeholder="https://example.com/avatar.jpg"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('photo')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="rating" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Rating Bintang</label>
                    <select name="rating" id="rating" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>5 - Sangat Memuaskan</option>
                        <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 - Bagus</option>
                        <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 - Biasa Saja</option>
                        <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 - Kurang</option>
                        <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 - Kecewa</option>
                    </select>
                    @error('rating')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Testimoni</button>
            </div>
        </form>
    </div>
@endsection
