@extends('layouts.admin')

@section('page_title', 'Kelola Berita & Artikel')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-newspaper text-gemar-gold-500 mr-2"></i> Daftar Berita</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola artikel berita dan pengumuman untuk website publik.</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Berita
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Thumbnail</th>
                        <th class="pb-3">Judul Berita</th>
                        <th class="pb-3">Penulis</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Tanggal Publish</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($news as $article)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($article->photo)
                                    <img src="{{ $article->photo }}" alt="{{ $article->title }}" class="w-12 h-12 object-cover rounded-xl border border-slate-150">
                                @else
                                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-regular fa-newspaper"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800 max-w-xs truncate">{{ $article->title }}</td>
                            <td class="py-4 text-slate-500 font-semibold">{{ $article->author->name }}</td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $article->status === 'published' ? 'bg-green-150 text-green-700' : 'bg-amber-150 text-amber-700' }}">
                                    {{ $article->status }}
                                </span>
                            </td>
                            <td class="py-4 text-slate-400">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.news.edit', $article->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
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
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada berita. Silakan buat berita baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
