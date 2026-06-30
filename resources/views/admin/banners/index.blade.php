@extends('layouts.admin')

@section('page_title', 'Kelola Banner Hero Slides')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-sliders text-gemar-gold-500 mr-2"></i> Banner Slider Beranda</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola slide banner besar yang tampil di bagian paling atas halaman Beranda.</p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Banner
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Cover Slide</th>
                        <th class="pb-3">Judul Utama</th>
                        <th class="pb-3">Sub Judul</th>
                        <th class="pb-3">CTA Button</th>
                        <th class="pb-3">Urutan</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($banners as $banner)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($banner->image)
                                    <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="w-20 h-11 object-cover rounded-lg border border-slate-150">
                                @else
                                    <div class="w-20 h-11 bg-slate-100 rounded-lg flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-solid fa-sliders"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800 max-w-xs truncate">{{ $banner->title }}</td>
                            <td class="py-4 text-slate-450 max-w-xs truncate font-medium">{{ $banner->subtitle ?? '-' }}</td>
                            <td class="py-4">
                                @if($banner->cta_text && $banner->cta_link)
                                    <span class="bg-slate-50 border border-slate-200 text-slate-700 font-bold px-2.5 py-1 rounded-lg">
                                        {{ $banner->cta_text }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 font-mono font-bold">{{ $banner->order }}</td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $banner->is_active ? 'bg-green-150 text-green-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $banner->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini?')">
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
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada slide banner terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
