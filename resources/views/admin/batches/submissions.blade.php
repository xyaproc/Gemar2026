@extends('layouts.admin')

@section('page_title', 'Jawaban Tugas Peserta')

@section('admin_content')
    <div class="mb-4">
        <a href="{{ route('admin.batches.assignments', $batch->id) }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Tugas
        </a>
        <h2 class="font-heading font-extrabold text-lg text-slate-800 mt-2">Tugas: {{ $assignment->title }}</h2>
        <p class="text-xs text-slate-450 mt-1">Batch: {{ $batch->name }}</p>
    </div>

    <!-- Submissions Table Card -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden" x-data="{
        activeSubmission: null,
        scoreVal: '',
        feedbackVal: '',
        openGradeModal(sub, name) {
            this.activeSubmission = sub;
            this.activeSubmission.participant_name = name;
            this.scoreVal = sub.score !== null ? sub.score : '';
            this.feedbackVal = sub.feedback || '';
        }
    }">
        <div class="mb-6 pb-2 border-b border-slate-150 flex justify-between items-center">
            <div>
                <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-file-arrow-up text-gemar-gold-500 mr-2"></i> Jawaban & Pengumpulan Tugas</h3>
                <p class="text-xs text-slate-450 mt-1">Gunakan tombol <strong>Nilai</strong> untuk memeriksa pekerjaan dan menginput skor serta evaluasi feedback.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider bg-slate-50">
                        <th class="py-3 pl-4">Peserta</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Teks Jawaban</th>
                        <th class="py-3">Tautan / Lampiran</th>
                        <th class="py-3 text-center">Nilai</th>
                        <th class="py-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($participants as $part)
                        @php
                            $sub = $part->submissions->first();
                        @endphp
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-bold text-slate-800">
                                {{ $part->member->full_name }}
                                <span class="block text-[10px] text-slate-400 font-medium font-mono mt-0.5">{{ $part->member->user->email }}</span>
                            </td>
                            <td class="py-4">
                                @if(!$sub)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-slate-150 text-slate-600">
                                        Belum Kumpul
                                    </span>
                                @elseif($sub->status === 'submitted')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                                        Perlu Dinilai
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-green-150 text-green-700">
                                        Dinilai
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 max-w-xs">
                                @if($sub && $sub->submitted_text)
                                    <p class="truncate" title="{{ $sub->submitted_text }}">{{ $sub->submitted_text }}</p>
                                @else
                                    <span class="text-slate-350">-</span>
                                @endif
                            </td>
                            <td class="py-4">
                                @if($sub)
                                    <div class="flex flex-col gap-1">
                                        @if($sub->submitted_link)
                                            <a href="{{ $sub->submitted_link }}" target="_blank" class="text-blue-600 hover:underline font-semibold inline-flex items-center gap-1 text-[10px]">
                                                <i class="fa-solid fa-link text-[9px]"></i> Tautan Link
                                            </a>
                                        @endif
                                        @if($sub->submitted_file)
                                            <a href="{{ asset('storage/' . $sub->submitted_file) }}" target="_blank" class="text-purple-600 hover:underline font-semibold inline-flex items-center gap-1 text-[10px]">
                                                <i class="fa-solid fa-file-arrow-down text-[9px]"></i> Download Berkas
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-350">-</span>
                                @endif
                            </td>
                            <td class="py-4 text-center font-mono font-bold text-slate-800">
                                {{ $sub && $sub->score !== null ? $sub->score : '-' }}
                            </td>
                            <td class="py-4 pr-4 text-right">
                                @if($sub)
                                    <button @click="openGradeModal({{ json_encode($sub) }}, '{{ $part->member->full_name }}')" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-3 py-1.5 rounded-lg text-[10px] transition-colors">
                                        Nilai
                                    </button>
                                @else
                                    <button disabled class="bg-slate-100 text-slate-350 font-bold px-3 py-1.5 rounded-lg text-[10px] cursor-not-allowed">
                                        Nilai
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada peserta terdaftar di batch ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- GRADING SUBMISSION MODAL (AlpineJS) -->
        <div x-show="activeSubmission !== null" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak style="display: none;">
            <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl relative" @click.away="activeSubmission = null">
                <!-- Close -->
                <button @click="activeSubmission = null" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <h3 class="font-heading font-extrabold text-slate-800 text-base mb-4 border-b border-slate-200 pb-2">
                    <i class="fa-solid fa-file-invoice-dollar text-gemar-gold-500 mr-1.5"></i> Koreksi & Penilaian Tugas
                </h3>

                <div class="text-xs flex flex-col gap-2 mb-4 bg-slate-50 p-4 rounded-2xl border border-slate-150">
                    <div>
                        <span class="text-slate-450 block font-bold uppercase tracking-wider text-[9px]">Peserta:</span>
                        <strong class="text-slate-800" x-text="activeSubmission?.participant_name"></strong>
                    </div>
                    
                    <div x-show="activeSubmission?.submitted_text">
                        <span class="text-slate-450 block font-bold uppercase tracking-wider text-[9px]">Jawaban Teks:</span>
                        <p class="text-slate-700 leading-relaxed max-h-32 overflow-y-auto whitespace-pre-wrap font-mono bg-white p-2.5 rounded-lg border border-slate-150" x-text="activeSubmission?.submitted_text"></p>
                    </div>

                    <div class="flex flex-col gap-2 mt-1">
                        <div x-show="activeSubmission?.submitted_link">
                            <span class="text-slate-450 block font-bold uppercase tracking-wider text-[9px]">Link Lampiran:</span>
                            <a :href="activeSubmission?.submitted_link" target="_blank" class="text-blue-600 hover:underline font-bold truncate block" x-text="activeSubmission?.submitted_link"></a>
                        </div>
                        <div x-show="activeSubmission?.submitted_file">
                            <span class="text-slate-450 block font-bold uppercase tracking-wider text-[9px]">File Unggahan:</span>
                            <a :href="'/storage/' + activeSubmission?.submitted_file" target="_blank" class="text-purple-600 hover:underline font-bold inline-flex items-center gap-1 mt-0.5"><i class="fa-solid fa-file-arrow-down text-sm"></i> Unduh File Tugas</a>
                        </div>
                    </div>
                </div>

                <form :action="'/admin/batches/submissions/' + activeSubmission?.id + '/grade'" method="POST" class="flex flex-col gap-4">
                    @csrf
                    
                    <!-- Score Input -->
                    <div>
                        <label for="score" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Skor Penilaian (0 - 1000)</label>
                        <input type="number" step="0.1" name="score" id="score" required x-model="scoreVal" placeholder="Masukkan nilai..."
                               class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all font-mono font-bold">
                    </div>

                    <!-- Feedback Input -->
                    <div>
                        <label for="feedback" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Evaluasi / Feedback Tambahan</label>
                        <textarea name="feedback" id="feedback" rows="3" x-model="feedbackVal" placeholder="Tulis catatan evaluasi atau motivasi untuk peserta..."
                                  class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all"></textarea>
                    </div>

                    <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
                        <button type="submit" class="w-full bg-gemar-navy-950 text-white font-bold py-2.5 rounded-xl text-xs shadow-xs transition-colors">Simpan Penilaian</button>
                        <button type="button" @click="activeSubmission = null" class="border border-slate-200 text-slate-650 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-50 transition-colors px-4">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
