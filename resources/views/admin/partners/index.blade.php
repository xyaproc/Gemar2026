@extends('layouts.admin')

@section('page_title', 'Kelola Partner & Mitra')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-handshake text-gemar-gold-500 mr-2"></i> Daftar Mitra / Sponsor</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola logo partner yang bekerjasama dengan yayasan untuk ditampilkan di halaman beranda.</p>
            </div>
            <a href="{{ route('admin.partners.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Partner
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Logo</th>
                        <th class="pb-3">Nama Partner</th>
                        <th class="pb-3">Website URL</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($partners as $partner)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($partner->logo)
                                    <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="w-16 h-10 object-contain rounded-lg border border-slate-150 bg-slate-50 p-1">
                                @else
                                    <div class="w-16 h-10 bg-slate-100 rounded-lg flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-regular fa-handshake"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $partner->name }}</td>
                            <td class="py-4 font-mono">
                                @if($partner->website_url)
                                    <a href="{{ $partner->website_url }}" target="_blank" class="text-gemar-gold-600 hover:underline">
                                        {{ $partner->website_url }} <i class="fa-solid fa-arrow-up-right-from-square text-[9px] ml-0.5"></i>
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $partner->is_active ? 'bg-green-150 text-green-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $partner->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.partners.edit', $partner->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus partner ini?')">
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
                            <td colspan="5" class="text-center py-8 text-slate-400">Belum ada partner terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
