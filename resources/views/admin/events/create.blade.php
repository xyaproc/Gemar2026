@extends('layouts.admin')

@section('page_title', 'Tambah Event Baru')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-plus text-gemar-gold-500 mr-2"></i> Buat Event Baru</h3>
            <p class="text-xs text-slate-400 mt-1">Masukkan rincian agenda event sosial / kepemudaan GEMAR.</p>
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Event / Agenda</label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: Launching Buku Batch 3"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="program_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Hubungkan ke Program</label>
                    <select name="program_id" id="program_id" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="">-- Stand-Alone Event (Tidak Terikat Program) --</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Event</label>
                <textarea name="description" id="description" required rows="5" placeholder="Tulis deskripsi detail pelaksanaan agenda..."
                          class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Waktu Mulai</label>
                    <input type="datetime-local" name="start_date" id="start_date" required value="{{ old('start_date') }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('start_date')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Waktu Selesai</label>
                    <input type="datetime-local" name="end_date" id="end_date" required value="{{ old('end_date') }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('end_date')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Pelaksanaan</label>
                    <select name="status" id="status" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Akan Datang (Upcoming)</option>
                        <option value="running" {{ old('status') === 'running' ? 'selected' : '' }}>Sedang Berjalan (Running)</option>
                        <option value="finished" {{ old('status') === 'finished' ? 'selected' : '' }}>Selesai (Finished)</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="location" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tempat / Lokasi</label>
                <input type="text" name="location" id="location" required value="{{ old('location') }}" placeholder="Contoh: Gedung Perpusnas, Aula Utama"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('location')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Unggah Foto Event (File) atau Tulis URL Gambar</label>
                <input type="file" name="photo" id="photo" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all shadow-inner mb-2">
                <input type="text" name="photo_url" placeholder="http://atau tulis URL gambar eksternal di sini..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Event</button>
            </div>
        </form>
    </div>
@endsection
