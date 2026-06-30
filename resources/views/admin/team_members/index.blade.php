@extends('layouts.admin')

@section('page_title', 'Kelola Pengurus / Tim')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-users-line text-gemar-gold-500 mr-2"></i> Daftar Pengurus / Struktur Tim</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola daftar tim pengurus yang akan ditampilkan di halaman Tentang Kami.</p>
            </div>
            <a href="{{ route('admin.team-members.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Anggota
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Foto</th>
                        <th class="pb-3">Nama Lengkap</th>
                        <th class="pb-3">Jabatan</th>
                        <th class="pb-3">Kategori</th>
                        <th class="pb-3">Urutan</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($members as $member)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($member->photo)
                                    <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-10 h-10 object-cover rounded-full border border-slate-150">
                                @else
                                    <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-regular fa-user text-sm"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $member->name }}</td>
                            <td class="py-4 text-slate-550 font-medium">{{ $member->position }}</td>
                            <td class="py-4 font-bold uppercase text-[9px]">
                                <span class="px-2.5 py-0.5 rounded-md
                                    @if($member->category === 'founder') bg-amber-100 text-amber-800
                                    @elseif($member->category === 'board') bg-purple-100 text-purple-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ $member->category }}
                                </span>
                            </td>
                            <td class="py-4 font-mono font-bold">{{ $member->order }}</td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $member->is_active ? 'bg-green-150 text-green-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $member->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.team-members.edit', $member->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.team-members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota tim ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-red-500 hover:text-red-500 transition-all">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada anggota tim terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
