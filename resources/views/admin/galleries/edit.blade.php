@extends('layouts.admin')

@section('page_title', 'Edit Item Galeri')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-2xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-pen-to-square text-gemar-gold-500 mr-2"></i> Edit Item Galeri: {{ $gallery->title }}</h3>
            <p class="text-xs text-slate-400 mt-1">Ubah judul, tipe, tautan URL, atau status unggulan.</p>
        </div>

        <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" class="flex flex-col gap-5">
            @csrf
            @method('PUT')
            
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Galeri / Aktivitas</label>
                <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('title')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="type" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tipe Dokumentasi</label>
                    <select name="type" id="type" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="photo" {{ old('type', $gallery->type) === 'photo' ? 'selected' : '' }}>Foto Dokumentasi (Image URL)</option>
                        <option value="video" {{ old('type', $gallery->type) === 'video' ? 'selected' : '' }}>Video Dokumentasi (YouTube Embed URL)</option>
                    </select>
                    @error('type')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="is_featured" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tampilkan Sebagai Unggulan?</label>
                    <select name="is_featured" id="is_featured" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="0" {{ old('is_featured', $gallery->is_featured) == 0 ? 'selected' : '' }}>Tidak (Biasa)</option>
                        <option value="1" {{ old('is_featured', $gallery->is_featured) == 1 ? 'selected' : '' }}>Ya (Unggulan di Depan)</option>
                    </select>
                    @error('is_featured')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="file_path_or_url" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">File Path atau Tautan URL</label>
                <input type="text" name="file_path_or_url" id="file_path_or_url" required value="{{ old('file_path_or_url', $gallery->file_path_or_url) }}"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @if($gallery->type === 'photo' && $gallery->file_path_or_url)
                    <div class="mt-2">
                        <img src="{{ $gallery->file_path_or_url }}" alt="Preview foto" class="w-32 h-20 object-cover rounded-lg border border-slate-200">
                    </div>
                @endif
                @error('file_path_or_url')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
