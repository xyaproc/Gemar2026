@extends('layouts.admin')

@section('page_title', 'Edit Campaign Donasi')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-pen-to-square text-gemar-gold-500 mr-2"></i> Edit Campaign: {{ $campaign->title }}</h3>
            <p class="text-xs text-slate-400 mt-1">Perbarui detail, target dana, atau status campaign.</p>
        </div>

        <form action="{{ route('admin.donation-campaigns.update', $campaign->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
            @csrf
            @method('PUT')
            
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Campaign</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $campaign->title) }}"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @error('title')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="target_amount" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Target Dana (Rp)</label>
                    <input type="number" name="target_amount" id="target_amount" required value="{{ old('target_amount', $campaign->target_amount) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('target_amount')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Batas Akhir</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $campaign->end_date) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('end_date')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Campaign</label>
                    <select name="status" id="status" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Aktif (Terima Donasi)</option>
                        <option value="inactive" {{ old('status', $campaign->status) === 'inactive' ? 'selected' : '' }}>Non-Aktif (Sembunyikan / Selesai)</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi / Narasi Campaign</label>
                <textarea name="description" id="description" required rows="6"
                          class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">{{ old('description', $campaign->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Ubah Foto Cover (Pilih File) atau Tulis URL Gambar</label>
                @if($campaign->photo)
                    <div class="mb-3">
                        <img src="{{ $campaign->photo }}" alt="Foto campaign saat ini" class="w-32 h-20 object-cover rounded-xl border border-slate-200">
                    </div>
                @endif
                <input type="file" name="photo" id="photo" class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-sm transition-all shadow-inner mb-2">
                <input type="text" name="photo_url" value="{{ old('photo_url', $campaign->photo) }}" placeholder="http://atau tulis URL gambar eksternal di sini..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.donations.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
