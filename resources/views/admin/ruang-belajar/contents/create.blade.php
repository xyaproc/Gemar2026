@extends('layouts.admin')

@section('page_title', 'Tambah Materi Baru')

@section('admin_content')
    <div class="max-w-3xl bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
        <div class="mb-6 pb-3 border-b border-slate-200">
            <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-file-circle-plus text-gemar-gold-500 mr-2"></i> Formulir Tambah Materi Ruang Belajar</h3>
        </div>

        <form action="{{ route('admin.ruang-belajar-contents.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Kategori -->
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kategori Materi</label>
                    <select name="category_id" id="category_id" required
                            class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tipe Konten -->
                <div>
                    <label for="content_type" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tipe Konten</label>
                    <select name="content_type" id="content_type" required
                            class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                        <option value="soal" {{ old('content_type') === 'soal' ? 'selected' : '' }}>Soal Latihan (Dokumen/Berkas)</option>
                        <option value="inspirasi" {{ old('content_type') === 'inspirasi' ? 'selected' : '' }}>Konten Inspirasi (Artikel/Teks)</option>
                        <option value="video" {{ old('content_type') === 'video' ? 'selected' : '' }}>Video Pembelajaran (Link Embed)</option>
                        <option value="lainnya" {{ old('content_type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('content_type')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Judul -->
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Judul Materi</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}" placeholder="Masukkan judul materi pembelajaran..."
                       class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                @error('title')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Teks / Body Materi (terutama untuk artikel inspirasi) -->
            <div>
                <label for="body" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Isi Materi / Deskripsi (HTML/Text)</label>
                <textarea name="body" id="body" rows="6" placeholder="Tuliskan isi artikel inspirasi atau deskripsi panduan materi di sini..."
                          class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">{{ old('body') }}</textarea>
                @error('body')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- File Upload (untuk Soal) -->
            <div>
                <label for="file" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Unggah Berkas Pendukung (Dokumen / PDF / Gambar)</label>
                <input type="file" name="file" id="file"
                       class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-xs transition-all">
                <span class="text-[10px] text-slate-400 mt-1 block">Format diperbolehkan: PDF, DOC, DOCX, PPT, PPTX, ZIP, JPEG, PNG. Maksimal: 10 MB.</span>
                @error('file')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Link URL (untuk Video) -->
            <div>
                <label for="link_url" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tautan Link Eksternal / Video (YouTube/Vimeo)</label>
                <input type="url" name="link_url" id="link_url" value="{{ old('link_url') }}" placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxx"
                       class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                @error('link_url')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Urutan Tampil -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Urutan Tampil (Sort Order)</label>
                    <input type="number" name="sort_order" id="sort_order" required value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                    @error('sort_order')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Status Publikasi</label>
                    <select name="status" id="status" required
                            class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Simpan saja)</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publish (Tampilkan ke Member)</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-4 border-t border-slate-150 pt-6">
                <button type="submit" class="bg-gemar-navy-950 text-white font-bold px-6 py-3 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-sm">
                    Simpan Materi
                </button>
                <a href="{{ route('admin.ruang-belajar-contents.index') }}" class="border border-slate-200 text-slate-650 font-bold px-6 py-3 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
