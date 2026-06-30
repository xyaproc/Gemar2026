@extends('layouts.admin')

@section('page_title', 'Kelola Kategori Ruang Belajar')

@section('admin_content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8" x-data="{
        editMode: false,
        categoryId: null,
        categoryName: '',
        openCreate() {
            this.editMode = false;
            this.categoryId = null;
            this.categoryName = '';
        },
        openEdit(cat) {
            this.editMode = true;
            this.categoryId = cat.id;
            this.categoryName = cat.name;
        }
    }">
        <!-- Left 2 Cols: Categories List -->
        <div class="md:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="mb-6 pb-2 border-b border-slate-150">
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-folder text-gemar-gold-500 mr-2"></i> Daftar Kategori Aktif</h3>
                <p class="text-xs text-slate-450 mt-1">Kategori-kategori berikut digunakan untuk mengelompokkan materi di Ruang Belajar member.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3 pl-4">Nama Kategori</th>
                            <th class="pb-3">Slug Tautan</th>
                            <th class="pb-3">Jumlah Konten</th>
                            <th class="pb-3 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($categories as $cat)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-4 pl-4 font-bold text-slate-800">{{ $cat->name }}</td>
                                <td class="py-4 font-mono">{{ $cat->slug }}</td>
                                <td class="py-4 font-bold text-slate-700">{{ $cat->contents_count }} Materi</td>
                                <td class="py-4 pr-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="openEdit({{ json_encode($cat) }})" class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.ruang-belajar-categories.destroy', $cat->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-650 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Seluruh konten di dalamnya akan ikut terhapus!')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada kategori ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 1 Col: Create/Edit Form -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit">
            <h3 class="font-heading font-bold text-slate-800 text-sm mb-4 pb-2 border-b border-slate-150">
                <i class="fa-solid fa-pen-to-square text-gemar-gold-500 mr-2"></i>
                <span x-text="editMode ? 'Edit Kategori' : 'Kategori Baru'"></span>
            </h3>

            <form :action="editMode ? '/admin/ruang-belajar/categories/' + categoryId : '/admin/ruang-belajar/categories'" method="POST" class="flex flex-col gap-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label for="name" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Nama Kategori</label>
                    <input type="text" name="name" id="name" required x-model="categoryName" placeholder="Contoh: Modul Bimbingan / Bank Soal"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-xs" x-text="editMode ? 'Simpan Perubahan' : 'Tambah Kategori'"></button>
                    <button type="button" x-show="editMode" @click="openCreate()" class="border border-slate-200 text-slate-600 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-50 transition-colors px-4">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
