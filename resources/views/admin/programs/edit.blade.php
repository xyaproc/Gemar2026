@extends('layouts.admin')

@section('page_title', 'Edit Program')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-pen-to-square text-gemar-gold-500 mr-2"></i> Edit Program: {{ $program->name }}</h3>
            <p class="text-xs text-slate-400 mt-1">Ubah rincian program kerja sosial kepemudaan GEMAR.</p>
        </div>

        <form action="{{ route('admin.programs.update', $program->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Program</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $program->name) }}"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('name')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Lengkap</label>
                <textarea name="description" id="description" required rows="6"
                          class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">{{ old('description', $program->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="target" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Target Partisipan (Jumlah Pemuda)</label>
                    <input type="number" name="target" id="target" required min="0" value="{{ old('target', $program->target) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('target')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Aktif</label>
                    <select name="status" id="status" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="active" {{ old('status', $program->status) === 'active' ? 'selected' : '' }}>Aktif (Tampil)</option>
                        <option value="inactive" {{ old('status', $program->status) === 'inactive' ? 'selected' : '' }}>Non-Aktif (Sembunyikan)</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Ubah Foto Program (Pilih File) atau Tulis URL Gambar</label>
                @if($program->photo)
                    <div class="mb-3">
                        <img src="{{ $program->photo }}" alt="Foto program saat ini" class="w-32 h-20 object-cover rounded-xl border border-slate-200">
                    </div>
                @endif
                <input type="file" name="photo" id="photo" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all shadow-inner mb-2">
                <input type="text" name="photo_url" value="{{ old('photo_url', $program->photo) }}" placeholder="http://atau tulis URL gambar eksternal di sini..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
