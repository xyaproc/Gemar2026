@extends('layouts.admin')

@section('page_title', 'Kelola Tugas & Soal Batch')

@section('admin_content')
    <div class="mb-4">
        <a href="{{ route('admin.batches.index') }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Batch
        </a>
        <h2 class="font-heading font-extrabold text-lg text-slate-800 mt-2">Program: {{ $batch->name }}</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8" x-data="{
        editMode: false,
        assignmentId: null,
        assignmentTitle: '',
        assignmentDesc: '',
        assignmentDueDate: '',
        openCreate() {
            this.editMode = false;
            this.assignmentId = null;
            this.assignmentTitle = '';
            this.assignmentDesc = '';
            this.assignmentDueDate = '';
        },
        openEdit(assignment) {
            this.editMode = true;
            this.assignmentId = assignment.id;
            this.assignmentTitle = assignment.title;
            this.assignmentDesc = assignment.description;
            if (assignment.due_date) {
                const d = new Date(assignment.due_date);
                const pad = (n) => n.toString().padStart(2, '0');
                const formatted = d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
                this.assignmentDueDate = formatted;
            } else {
                this.assignmentDueDate = '';
            }
        }
    }">
        <!-- Left 2 Cols: Assignments List Table -->
        <div class="md:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="mb-6 pb-2 border-b border-slate-150">
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Daftar Tugas & Soal</h3>
                <p class="text-xs text-slate-450 mt-1">Daftar tugas yang harus dikerjakan oleh member peserta batch belajar ini.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3 pl-4">Judul Tugas / Soal</th>
                            <th class="pb-3">Batas Pengumpulan (Due Date)</th>
                            <th class="pb-3 text-center">Submissions</th>
                            <th class="pb-3 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($batch->assignments as $assignment)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-4 pl-4 font-bold text-slate-800">
                                    {{ $assignment->title }}
                                    <span class="block text-[10px] text-slate-400 font-medium mt-0.5 line-clamp-2">{!! nl2br(e($assignment->description)) !!}</span>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">
                                    {{ $assignment->due_date ? $assignment->due_date->format('d M Y - H:i') . ' WIB' : 'Tidak ada batas waktu' }}
                                </td>
                                <td class="py-4 text-center">
                                    <a href="{{ route('admin.batches.assignments.submissions', [$batch->id, $assignment->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                                        <i class="fa-solid fa-file-arrow-up"></i> Lihat Jawaban
                                    </a>
                                </td>
                                <td class="py-4 pr-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="openEdit({{ json_encode($assignment) }})" class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST" action="/admin/batches/{{ $batch->id }}/assignments/{{ $assignment->id }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-650 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh berkas jawaban peserta terkait tugas ini juga akan ikut terhapus!')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-slate-450 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada tugas/soal yang ditambahkan di batch ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 font-bold">
                <span>Total Tugas: {{ $batch->assignments->count() }} Tugas</span>
            </div>
        </div>

        <!-- Right 1 Col: Create/Edit Form -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit">
            <h3 class="font-heading font-bold text-slate-800 text-sm mb-4 pb-2 border-b border-slate-150">
                <i class="fa-solid fa-pen-to-square text-gemar-gold-500 mr-2"></i>
                <span x-text="editMode ? 'Edit Tugas / Soal' : 'Tambah Tugas Baru'"></span>
            </h3>

            <form :action="editMode ? '/admin/batches/{{ $batch->id }}/assignments/' + assignmentId : '/admin/batches/{{ $batch->id }}/assignments'" method="POST" class="flex flex-col gap-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- Judul Tugas -->
                <div>
                    <label for="title" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Judul Tugas / Soal</label>
                    <input type="text" name="title" id="title" required x-model="assignmentTitle" placeholder="Contoh: Tugas 1: Studi Kasus Kepemimpinan"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                </div>

                <!-- Deskripsi / Soal -->
                <div>
                    <label for="description" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Pertanyaan / Instruksi Tugas</label>
                    <textarea name="description" id="description" rows="5" required x-model="assignmentDesc" placeholder="Tuliskan petunjuk tugas, pertanyaan soal, atau kriteria penilaian..."
                              class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all"></textarea>
                </div>

                <!-- Batas Pengumpulan -->
                <div>
                    <label for="due_date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Batas Waktu Pengumpulan (Opsional)</label>
                    <input type="datetime-local" name="due_date" id="due_date" x-model="assignmentDueDate"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-xs" x-text="editMode ? 'Simpan Perubahan' : 'Tambah Tugas'"></button>
                    <button type="button" x-show="editMode" @click="openCreate()" class="border border-slate-200 text-slate-650 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-50 transition-colors px-4">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
