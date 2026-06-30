@extends('layouts.admin')

@section('page_title', 'Kelola Materi Ruang Belajar')

@section('admin_content')
    <div class="flex flex-col gap-6" x-data="{
        orders: [],
        addOrder(id, orderVal) {
            const index = this.orders.findIndex(item => item.id == id);
            if (index > -1) {
                this.orders[index].sort_order = parseInt(orderVal);
            } else {
                this.orders.push({ id: id, sort_order: parseInt(orderVal) });
            }
        },
        saveOrder() {
            if (this.orders.length === 0) return;
            fetch('{{ route('admin.ruang-belajar-contents.reorder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ orders: this.orders })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Gagal memperbarui urutan materi.');
                }
            });
        }
    }">
        <!-- Top Toolbar Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
            <form method="GET" action="{{ route('admin.ruang-belajar-contents.index') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Search -->
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul materi..."
                       class="bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-xs transition-all w-full sm:w-64">
                
                <!-- Category Filter -->
                <select name="category_id" class="bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-xs transition-all w-full sm:w-auto">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="bg-gemar-navy-950 text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('admin.ruang-belajar-contents.index') }}" class="border border-slate-200 text-slate-650 font-bold px-4 py-2 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                        Clear
                    </a>
                @endif
            </form>

            <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                <button @click="saveOrder()" x-show="orders.length > 0" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-xs transition-colors">
                    <i class="fa-solid fa-save mr-1"></i> Simpan Urutan
                </button>
                <a href="{{ route('admin.ruang-belajar-contents.create') }}" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold px-4 py-2 rounded-xl text-xs shadow-md shadow-gemar-gold-500/10 flex items-center gap-1.5 transition-all">
                    <i class="fa-solid fa-circle-plus"></i> Konten Baru
                </a>
            </div>
        </div>

        <!-- Contents List Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="mb-4 pb-2 border-b border-slate-150">
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-graduation-cap text-gemar-gold-500 mr-2"></i> Daftar Konten Pembelajaran</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3 pl-4">Kategori / Urutan</th>
                            <th class="pb-3">Judul Konten</th>
                            <th class="pb-3">Tipe</th>
                            <th class="pb-3">Tanggal Publish</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($contents as $item)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-4 pl-4 font-bold text-slate-800">
                                    <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded-md text-[10px]">{{ $item->category->name }}</span>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <span class="text-[9px] text-slate-400 font-bold">Urutan:</span>
                                        <input type="number" value="{{ $item->sort_order }}" @change="addOrder({{ $item->id }}, $event.target.value)"
                                               class="w-12 bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded px-1.5 py-0.5 text-center text-[10px] transition-all font-mono font-bold">
                                    </div>
                                </td>
                                <td class="py-4 font-semibold text-slate-800 max-w-sm">
                                    {{ $item->title }}
                                </td>
                                <td class="py-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                        {{ $item->content_type === 'soal' ? 'bg-emerald-50 text-emerald-700' : ($item->content_type === 'video' ? 'bg-red-50 text-red-700' : ($item->content_type === 'inspirasi' ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700')) }}">
                                        {{ $item->content_type }}
                                    </span>
                                </td>
                                <td class="py-4 text-slate-500">{{ $item->published_at ? $item->published_at->format('d M Y - H:i') : 'Belum Dipublish' }}</td>
                                <td class="py-4">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                        {{ $item->status === 'published' ? 'bg-green-150 text-green-700' : 'bg-slate-150 text-slate-600' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="py-4 pr-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.ruang-belajar-contents.edit', $item->id) }}" class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.ruang-belajar-contents.destroy', $item->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-650 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-450 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada konten materi yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $contents->links() }}
            </div>
        </div>
    </div>
@endsection
