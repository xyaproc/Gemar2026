@extends('layouts.admin')

@section('page_title', 'Kelola Galeri Foto & Video')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-image text-gemar-gold-500 mr-2"></i> Item Galeri Dokumentasi</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola arsip dokumentasi berupa foto atau link video YouTube kegiatan sosial.</p>
            </div>
            <a href="{{ route('admin.galleries.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Item Galeri
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Preview</th>
                        <th class="pb-3">Judul Galeri</th>
                        <th class="pb-3">Tipe</th>
                        <th class="pb-3">Path / Tautan URL</th>
                        <th class="pb-3">Unggulan (Featured)</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($galleries as $gallery)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($gallery->type === 'photo')
                                    <img src="{{ $gallery->file_path_or_url }}" alt="{{ $gallery->title }}" class="w-16 h-10 object-cover rounded-lg border border-slate-150">
                                @else
                                    <div class="w-16 h-10 bg-gemar-navy-950 text-gemar-gold-500 rounded-lg flex items-center justify-center border border-slate-150 text-base">
                                        <i class="fa-solid fa-video"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $gallery->title ?? 'Untitled' }}</td>
                            <td class="py-4 font-bold uppercase text-[9px]">
                                <span class="px-2 py-0.5 rounded-md {{ $gallery->type === 'photo' ? 'bg-indigo-100 text-indigo-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $gallery->type }}
                                </span>
                            </td>
                            <td class="py-4 font-mono text-slate-450 max-w-xs truncate">
                                <a href="{{ $gallery->file_path_or_url }}" target="_blank" class="hover:underline">
                                    {{ $gallery->file_path_or_url }}
                                </a>
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $gallery->is_featured ? 'bg-amber-150 text-amber-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $gallery->is_featured ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item galeri ini?')">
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
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada item galeri terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
