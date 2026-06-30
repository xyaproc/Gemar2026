@extends('layouts.admin')

@section('page_title', 'Kelola Batch Learning')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <!-- Header -->
        <div class="mb-6 pb-4 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Program Batch Learning</h3>
                <p class="text-xs text-slate-400 mt-1">Buat program belajar intensif baru, atur sesi materi kelas, berikan penilaian siswa, dan bagikan sertifikat kelulusan.</p>
            </div>
            <a href="{{ route('admin.batches.create') }}" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold px-4 py-2 rounded-xl text-xs shadow-md shadow-gemar-gold-500/10 flex items-center gap-1.5 transition-all">
                <i class="fa-solid fa-circle-plus"></i> Buat Batch Baru
            </a>
        </div>

        <!-- Table Grid -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Nama Program Batch</th>
                        <th class="pb-3">Periode Mulai - Selesai</th>
                        <th class="pb-3 text-center">Sesi Kelas</th>
                        <th class="pb-3 text-center">Peserta</th>
                        <th class="pb-3 text-center">KKM Lulus</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($batches as $batch)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-bold text-slate-800">
                                {{ $batch->name }}
                            </td>
                            <td class="py-4 text-slate-500">
                                {{ $batch->start_date->format('d M Y') }} s/d {{ $batch->end_date->format('d M Y') }}
                            </td>
                            <td class="py-4 text-center font-bold text-slate-700">
                                <a href="{{ route('admin.batches.sessions', $batch->id) }}" class="text-blue-600 hover:underline flex items-center justify-center gap-1">
                                    <i class="fa-regular fa-calendar-check"></i> {{ $batch->sessions_count }} Sesi
                                </a>
                            </td>
                            <td class="py-4 text-center font-bold text-slate-700">
                                <a href="{{ route('admin.batches.participants', $batch->id) }}" class="text-purple-600 hover:underline flex items-center justify-center gap-1">
                                    <i class="fa-solid fa-users text-[10px]"></i> {{ $batch->participants_count }} Peserta
                                </a>
                            </td>
                            <td class="py-4 text-center font-mono font-bold text-slate-800">
                                {{ $batch->passing_grade }}
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $batch->status === 'completed' ? 'bg-slate-150 text-slate-600' : ($batch->status === 'ongoing' ? 'bg-green-150 text-green-700' : 'bg-blue-50 text-blue-600') }}">
                                    @if($batch->status === 'completed') Selesai @elseif($batch->status === 'ongoing') Berlangsung @else Akan Datang @endif
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.batches.sessions', $batch->id) }}" class="bg-blue-50 border border-blue-150 hover:bg-blue-100 text-blue-700 font-bold px-2.5 py-1.5 rounded-lg text-[9px] transition-colors">
                                        Sesi
                                    </a>
                                    <a href="{{ route('admin.batches.assignments', $batch->id) }}" class="bg-emerald-50 border border-emerald-150 hover:bg-emerald-100 text-emerald-700 font-bold px-2.5 py-1.5 rounded-lg text-[9px] transition-colors">
                                        Tugas
                                    </a>
                                    <a href="{{ route('admin.batches.participants', $batch->id) }}" class="bg-purple-50 border border-purple-150 hover:bg-purple-100 text-purple-700 font-bold px-2.5 py-1.5 rounded-lg text-[9px] transition-colors">
                                        Peserta & Nilai
                                    </a>
                                    <a href="{{ route('admin.batches.edit', $batch->id) }}" class="p-1.5 bg-slate-50 border border-slate-150 rounded-xl hover:border-amber-500 hover:text-amber-500 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-slate-50 border border-slate-150 rounded-xl hover:border-red-500 hover:text-red-500 transition-all" onclick="return confirm('Apakah Anda yakin ingin menghapus program batch belajar ini beserta seluruh data nilai di dalamnya?')">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-450 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada program batch kelas belajar yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $batches->links() }}
        </div>
    </div>
@endsection
