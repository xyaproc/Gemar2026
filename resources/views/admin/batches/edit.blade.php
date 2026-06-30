@extends('layouts.admin')

@section('page_title', 'Edit Batch')

@section('admin_content')
    <div class="max-w-3xl bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
        <div class="mb-6 pb-3 border-b border-slate-200">
            <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-square-pen text-gemar-gold-500 mr-2"></i> Formulir Edit Program Batch</h3>
        </div>

        <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST" class="flex flex-col gap-5">
            @csrf
            @method('PUT')

            <!-- Nama Batch -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Nama Program / Batch</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $batch->name) }}" placeholder="Contoh: Program Pemimpin Muda GEMAR Batch 3"
                       class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                @error('name')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi / Keterangan</label>
                <textarea name="description" id="description" rows="4" placeholder="Tuliskan detail program belajar, kurikulum singkat, atau informasi umum lainnya..."
                          class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">{{ old('description', $batch->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- WhatsApp Group Link -->
            <div>
                <label for="whatsapp_group_link" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">WhatsApp Group Link (Opsional)</label>
                <input type="url" name="whatsapp_group_link" id="whatsapp_group_link" value="{{ old('whatsapp_group_link', $batch->whatsapp_group_link) }}" placeholder="Contoh: https://chat.whatsapp.com/xxxxxx"
                       class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                @error('whatsapp_group_link')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Tanggal Mulai -->
                <div>
                    <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" required value="{{ old('start_date', $batch->start_date->format('Y-m-d')) }}"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                    @error('start_date')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="end_date" required value="{{ old('end_date', $batch->end_date->format('Y-m-d')) }}"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                    @error('end_date')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <!-- Kuota Peserta -->
                <div>
                    <label for="quota" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kuota Peserta</label>
                    <input type="number" name="quota" id="quota" value="{{ old('quota', $batch->quota) }}" min="1" placeholder="Unlimited"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                    @error('quota')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- KKM Kelulusan -->
                <div>
                    <label for="passing_grade" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">KKM Kelulusan</label>
                    <input type="number" step="0.1" name="passing_grade" id="passing_grade" required value="{{ old('passing_grade', $batch->passing_grade) }}" min="0" max="1000"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                    @error('passing_grade')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Status Kelas</label>
                    <select name="status" id="status" required
                            class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                        <option value="upcoming" {{ old('status', $batch->status) === 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                        <option value="ongoing" {{ old('status', $batch->status) === 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="completed" {{ old('status', $batch->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-4 border-t border-slate-150 pt-6">
                <button type="submit" class="bg-gemar-navy-950 text-white font-bold px-6 py-3 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.batches.index') }}" class="border border-slate-200 text-slate-650 font-bold px-6 py-3 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
