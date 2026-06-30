@extends('layouts.admin')

@section('page_title', 'Edit Anggota Tim')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm max-w-2xl">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-pen-to-square text-gemar-gold-500 mr-2"></i> Edit Anggota: {{ $teamMember->name }}</h3>
            <p class="text-xs text-slate-400 mt-1">Perbarui biodata, peran, atau foto pengurus.</p>
        </div>

        <form action="{{ route('admin.team-members.update', $teamMember->id) }}" method="POST" class="flex flex-col gap-5">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $teamMember->name) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="position" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jabatan / Posisi</label>
                    <input type="text" name="position" id="position" required value="{{ old('position', $teamMember->position) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('position')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori Peran</label>
                    <select name="category" id="category" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="staff" {{ old('category', $teamMember->category) === 'staff' ? 'selected' : '' }}>Staff / Pengurus Harian</option>
                        <option value="board" {{ old('category', $teamMember->category) === 'board' ? 'selected' : '' }}>Dewan Penasihat / Board</option>
                        <option value="founder" {{ old('category', $teamMember->category) === 'founder' ? 'selected' : '' }}>Pendiri / Founder</option>
                    </select>
                    @error('category')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="order" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">No. Urut Tampil</label>
                    <input type="number" name="order" id="order" required min="1" value="{{ old('order', $teamMember->order) }}"
                           class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                    @error('order')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Tampil</label>
                    <select name="is_active" id="is_active" required class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                        <option value="1" {{ old('is_active', $teamMember->is_active) == 1 ? 'selected' : '' }}>Aktif (Tampil)</option>
                        <option value="0" {{ old('is_active', $teamMember->is_active) == 0 ? 'selected' : '' }}>Non-Aktif (Sembunyikan)</option>
                    </select>
                    @error('is_active')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Foto URL</label>
                <input type="text" name="photo" id="photo" value="{{ old('photo', $teamMember->photo) }}"
                       class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all shadow-inner">
                @if($teamMember->photo)
                    <div class="mt-2">
                        <img src="{{ $teamMember->photo }}" alt="Foto pengurus saat ini" class="w-16 h-16 object-cover rounded-full border border-slate-200">
                    </div>
                @endif
                @error('photo')
                    <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.team-members.index') }}" class="px-5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
