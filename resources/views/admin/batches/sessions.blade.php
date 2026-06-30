@extends('layouts.admin')

@section('page_title', 'Kelola Sesi Batch')

@section('admin_content')
    <div class="mb-4">
        <a href="{{ route('admin.batches.index') }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Batch
        </a>
        <h2 class="font-heading font-extrabold text-lg text-slate-800 mt-2">Program: {{ $batch->name }}</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8" x-data="{
        editMode: false,
        sessionId: null,
        sessionName: '',
        sessionDate: '',
        sessionDesc: '',
        sessionMaxScore: 100,
        openCreate() {
            this.editMode = false;
            this.sessionId = null;
            this.sessionName = '';
            this.sessionDate = '';
            this.sessionDesc = '';
            this.sessionMaxScore = 100;
        },
        openEdit(session) {
            this.editMode = true;
            this.sessionId = session.id;
            this.sessionName = session.name;
            // Format datetime for datetime-local input
            const d = new Date(session.session_date);
            const pad = (n) => n.toString().padStart(2, '0');
            const formatted = d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
            this.sessionDate = formatted;
            this.sessionDesc = session.description || '';
            this.sessionMaxScore = session.max_score;
        }
    }">
        <!-- Left 2 Cols: Sessions List Table -->
        <div class="md:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="mb-6 pb-2 border-b border-slate-150">
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-calendar-days text-gemar-gold-500 mr-2"></i> Jadwal Sesi Pembelajaran</h3>
                <p class="text-xs text-slate-450 mt-1">Sesi belajar di bawah ini otomatis menentukan total nilai maksimal kelulusan (KKM: {{ $batch->passing_grade }}).</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3 pl-4">Nama Sesi</th>
                            <th class="pb-3">Tanggal & Waktu Sesi</th>
                            <th class="pb-3 text-center">Bobot Maks Nilai</th>
                            <th class="pb-3 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($batch->sessions as $session)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-4 pl-4 font-bold text-slate-800">
                                    {{ $session->name }}
                                    <span class="block text-[10px] text-slate-400 font-medium mt-0.5 line-clamp-1">{{ $session->description ?? 'Tidak ada deskripsi singkat.' }}</span>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">
                                    {{ $session->session_date->format('d M Y - H:i') }} WIB
                                </td>
                                <td class="py-4 text-center font-mono font-bold text-slate-800">
                                    {{ $session->max_score }}
                                </td>
                                <td class="py-4 pr-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="openEdit({{ json_encode($session) }})" class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST" action="/admin/batches/{{ $batch->id }}/sessions/{{ $session->id }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-650 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus sesi ini? Nilai peserta terkait sesi ini juga akan ikut terhapus!')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-slate-450 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada sesi bimbingan belajar dibuat untuk batch ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between text-xs text-slate-500 font-bold">
                <span>Total Sesi: {{ $batch->sessions->count() }} Sesi</span>
                <span class="text-gemar-gold-600">Total Akumulasi Maksimal Bobot Nilai: {{ $batch->sessions->sum('max_score') }}</span>
            </div>
        </div>

        <!-- Right 1 Col: Create/Edit Session Form -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit">
            <h3 class="font-heading font-bold text-slate-800 text-sm mb-4 pb-2 border-b border-slate-150">
                <i class="fa-solid fa-pen-to-square text-gemar-gold-500 mr-2"></i>
                <span x-text="editMode ? 'Edit Sesi Kelas' : 'Tambah Sesi Baru'"></span>
            </h3>

            <form :action="editMode ? '/admin/batches/{{ $batch->id }}/sessions/' + sessionId : '/admin/batches/{{ $batch->id }}/sessions'" method="POST" class="flex flex-col gap-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- Nama Sesi -->
                <div>
                    <label for="session_name" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Nama Sesi / Judul Kelas</label>
                    <input type="text" name="name" id="session_name" required x-model="sessionName" placeholder="Contoh: Sesi 1: Dasar Kepemimpinan"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                </div>

                <!-- Tanggal & Waktu -->
                <div>
                    <label for="session_date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tanggal & Waktu Mulai</label>
                    <input type="datetime-local" name="session_date" id="session_date" required x-model="sessionDate"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                </div>

                <!-- Deskripsi Materi -->
                <div>
                    <label for="session_description" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Materi Singkat (Deskripsi)</label>
                    <textarea name="description" id="session_description" rows="3" x-model="sessionDesc" placeholder="Jelaskan deskripsi atau submateri bimbingan kelas..."
                              class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all"></textarea>
                </div>

                <!-- Bobot Maksimum -->
                <div>
                    <label for="session_max_score" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Bobot Nilai Maksimal</label>
                    <input type="number" name="max_score" id="session_max_score" required x-model="sessionMaxScore" min="1"
                           class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-xs" x-text="editMode ? 'Simpan Sesi' : 'Tambah Sesi'"></button>
                    <button type="button" x-show="editMode" @click="openCreate()" class="border border-slate-200 text-slate-650 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-50 transition-colors px-4">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
