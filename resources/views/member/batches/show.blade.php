@extends('layouts.public')

@section('title', $batch->name)

@section('content')
    <!-- Main Content Grid -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Left 2 Cols: Batch Info & Sessions -->
            <div class="lg:col-span-2 flex flex-col gap-8">
                <!-- Back Link -->
                <a href="{{ route('batches.index') }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1.5 self-start">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Program
                </a>

                <!-- Title & Header -->
                <div class="flex flex-col gap-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-gemar-gold-100 text-gemar-gold-800 self-start">
                        Program Kelas Intensif
                    </span>
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-800 leading-tight">{{ $batch->name }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">{{ $batch->description }}</p>
                </div>

                <!-- Sessions List -->
                <div class="flex flex-col gap-4">
                    <h3 class="font-heading font-bold text-slate-800 text-base border-b border-slate-100 pb-3"><i class="fa-solid fa-book-bookmark text-gemar-gold-500 mr-2"></i> Jadwal & Materi Sesi</h3>
                    
                    @forelse($batch->sessions as $index => $session)
                        @php
                            $userScore = $isEnrolled && isset($scores[$session->id]) ? $scores[$session->id]->score : null;
                        @endphp

                        <div class="border border-slate-200 rounded-2xl p-5 hover:border-slate-350 transition-colors flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-gemar-navy-900 text-white flex items-center justify-center flex-shrink-0 font-bold text-sm">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-heading font-bold text-slate-800 text-sm sm:text-base leading-snug">{{ $session->name }}</h4>
                                    <p class="text-[10px] text-slate-400 font-semibold mt-0.5"><i class="fa-regular fa-clock mr-1"></i> Waktu: {{ $session->session_date->format('d M Y - H:i') }} WIB</p>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-2">{{ $session->description ?? 'Deskripsi materi sesi belum dicantumkan.' }}</p>
                                </div>
                            </div>

                            <div class="pt-4 sm:pt-0 border-t sm:border-t-0 border-slate-100 w-full sm:w-auto flex flex-row sm:flex-col items-center sm:items-end justify-between gap-1 flex-shrink-0">
                                <span class="text-[10px] uppercase font-extrabold text-slate-400">Bobot Maks: {{ $session->max_score }}</span>
                                
                                @if($isEnrolled)
                                    @if($userScore !== null)
                                        <span class="text-xs font-bold text-gemar-navy-800 bg-slate-100 px-2.5 py-1 rounded-md mt-1">
                                            Nilai: <strong class="text-gemar-gold-600 font-extrabold text-sm">{{ $userScore }}</strong>
                                        </span>
                                    @else
                                        <span class="text-[10px] text-slate-400 font-bold bg-slate-50 px-2.5 py-1 rounded-md mt-1 border border-slate-100">
                                            Belum Dinilai
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 bg-slate-50 rounded-2xl text-slate-400 border border-slate-150">
                            Belum ada jadwal sesi belajar yang dirilis untuk batch ini.
                        </div>
                    @endforelse
                </div>

                <!-- Session Alerts for Assignments -->
                @if(session('error'))
                    <div class="mt-6 bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                        <span class="text-xs font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Assignments Section -->
                @if($isEnrolled)
                    <div class="flex flex-col gap-4 mt-6 border-t border-slate-100 pt-8" x-data="{ activeAssignmentForm: null }">
                        <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Tugas & Soal Kelas</h3>
                        
                        @forelse($batch->assignments as $assignment)
                            @php
                                // Get member's submission for this assignment
                                $submission = $assignment->submissions->first();
                            @endphp
                            
                            <div class="border border-slate-200 rounded-2xl p-5 hover:border-slate-350 transition-colors flex flex-col gap-4">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                    <div>
                                        <h4 class="font-heading font-bold text-slate-800 text-sm sm:text-base leading-snug">{{ $assignment->title }}</h4>
                                        <p class="text-[10px] text-slate-450 font-semibold mt-0.5"><i class="fa-regular fa-clock mr-1"></i> Batas Waktu: {{ $assignment->due_date ? $assignment->due_date->format('d M Y - H:i') . ' WIB' : 'Tidak ada batas waktu' }}</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if(!$submission)
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-slate-150 text-slate-650">
                                                Belum Dikerjakan
                                            </span>
                                        @elseif($submission->status === 'submitted')
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 font-bold">
                                                Sudah Dikirim
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-green-150 text-green-700 font-bold">
                                                Nilai: <strong class="font-black text-sm">{{ $submission->score }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <p class="text-xs text-slate-500 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-150 whitespace-pre-wrap">{!! nl2br(e($assignment->description)) !!}</p>
                                
                                @if($submission && $submission->feedback)
                                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl text-xs text-blue-800">
                                        <strong><i class="fa-regular fa-comment-dots mr-1"></i> Catatan/Feedback Pengajar:</strong>
                                        <p class="mt-1 leading-relaxed">{{ $submission->feedback }}</p>
                                    </div>
                                @endif

                                <!-- Form toggle or submission details -->
                                <div class="mt-2">
                                    @if(!$submission || $submission->status === 'submitted')
                                        <button @click="activeAssignmentForm = (activeAssignmentForm === {{ $assignment->id }} ? null : {{ $assignment->id }})" 
                                                class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2 rounded-xl text-xs transition-colors">
                                            <i class="fa-solid fa-paper-plane mr-1.5"></i> {{ $submission ? 'Kirim Ulang Jawaban' : 'Kerjakan / Kirim Tugas' }}
                                        </button>
                                        
                                        <!-- Submission Form -->
                                        <div x-show="activeAssignmentForm === {{ $assignment->id }}" class="mt-4 border-t border-slate-100 pt-4 flex flex-col gap-4" x-cloak style="display: none;">
                                            <form action="{{ route('batches.assignments.submit', [$batch->slug, $assignment->id]) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                                                @csrf
                                                
                                                <div>
                                                    <label for="submitted_text_{{ $assignment->id }}" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Teks Jawaban / Respon</label>
                                                    <textarea name="submitted_text" id="submitted_text_{{ $assignment->id }}" rows="3" placeholder="Tuliskan jawaban Anda atau keterangan pengerjaan di sini..."
                                                              class="w-full bg-slate-55 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">{{ old('submitted_text', $submission->submitted_text ?? '') }}</textarea>
                                                </div>

                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label for="submitted_link_{{ $assignment->id }}" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tautan Link Tugas (Google Drive/Github/Figma)</label>
                                                        <input type="url" name="submitted_link" id="submitted_link_{{ $assignment->id }}" value="{{ old('submitted_link', $submission->submitted_link ?? '') }}" placeholder="https://..."
                                                               class="w-full bg-slate-55 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all font-mono">
                                                    </div>
                                                    <div>
                                                        <label for="submitted_file_{{ $assignment->id }}" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Unggah Lampiran Berkas (Opsional)</label>
                                                        <input type="file" name="submitted_file" id="submitted_file_{{ $assignment->id }}" 
                                                               class="w-full bg-slate-55 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-1.5 text-xs transition-all">
                                                        <span class="text-[9px] text-slate-400 mt-1 block">Format: PDF, ZIP, RAR, Doc, Gambar. Maks: 10 MB.</span>
                                                    </div>
                                                </div>

                                                <div class="flex gap-2 justify-end">
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition-colors">
                                                        Kirim Jawaban
                                                    </button>
                                                    <button type="button" @click="activeAssignmentForm = null" class="border border-slate-200 text-slate-650 font-bold px-4 py-2 rounded-xl text-xs hover:bg-slate-50 transition-colors">
                                                        Batal
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @else
                                        <!-- Already graded, display submission info -->
                                        <div class="bg-slate-50 border border-slate-150 p-4 rounded-xl text-xs flex flex-col gap-2 mt-2">
                                            <span class="font-bold text-slate-650 uppercase tracking-wide text-[10px]"><i class="fa-solid fa-square-check text-green-600"></i> Tugas Anda telah dinilai</span>
                                            
                                            @if($submission->submitted_text)
                                                <div>
                                                    <span class="text-slate-450 block font-bold">Jawaban Anda:</span>
                                                    <p class="text-slate-600 bg-white border border-slate-100 p-2.5 rounded mt-1 font-mono text-[11px]">{{ $submission->submitted_text }}</p>
                                                </div>
                                            @endif

                                            <div class="flex gap-4 mt-1">
                                                @if($submission->submitted_link)
                                                    <a href="{{ $submission->submitted_link }}" target="_blank" class="text-blue-600 hover:underline font-bold inline-flex items-center gap-1">
                                                        <i class="fa-solid fa-link text-[10px]"></i> Link Tautan
                                                    </a>
                                                @endif
                                                @if($submission->submitted_file)
                                                    <a href="{{ asset('storage/' . $submission->submitted_file) }}" target="_blank" class="text-purple-600 hover:underline font-bold inline-flex items-center gap-1">
                                                        <i class="fa-solid fa-file-arrow-down text-[10px]"></i> Berkas Lampiran
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 bg-slate-50 rounded-2xl text-slate-400 border border-slate-150">
                                Belum ada tugas atau soal yang diberikan untuk batch belajar ini.
                            </div>
                        @endforelse
                    </div>
                @endif
            </div>

            <!-- Right 1 Col: Sidebar Status / Registration -->
            <div class="flex flex-col gap-6">
                <!-- Enrollment Status Card -->
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm">
                    <h3 class="font-heading font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 pb-2 border-b border-slate-250"><i class="fa-solid fa-clipboard-user text-gemar-gold-500 mr-1.5"></i> Status Keikutsertaan</h3>
                    
                    @if($isEnrolled)
                        <div class="flex flex-col gap-5">
                            <!-- Enrolled Tag -->
                            <div class="bg-green-50 border border-green-200 rounded-2xl p-4 text-center">
                                <span class="block text-[10px] uppercase font-black tracking-widest text-green-700 font-heading">Status Pendaftaran</span>
                                <strong class="text-green-800 text-base font-extrabold block mt-0.5"><i class="fa-solid fa-circle-check"></i> Terdaftar Aktif</strong>
                            </div>

                            <!-- Grade Stats -->
                            <div class="flex flex-col gap-2 bg-white border border-slate-150 rounded-2xl p-4">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-400 font-medium">Nilai Akumulasi:</span>
                                    <strong class="text-slate-850 font-bold">{{ $isEnrolled->total_score }} / {{ $batch->sessions->sum('max_score') }}</strong>
                                </div>
                                <div class="flex justify-between items-center text-xs mt-1">
                                    <span class="text-slate-400 font-medium">KKM Kelulusan:</span>
                                    <strong class="text-slate-850 font-bold">{{ $batch->passing_grade }}</strong>
                                </div>
                                
                                <hr class="my-2 border-slate-100">
                                
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-400 font-medium">Kelulusan:</span>
                                    @if($batch->status === 'completed')
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                            {{ $isEnrolled->is_passed ? 'bg-green-150 text-green-700' : 'bg-red-150 text-red-700' }}">
                                            {{ $isEnrolled->is_passed ? 'Lulus' : 'Belum Lulus' }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-150 text-blue-700">
                                            Sedang Berjalan
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Certificate if Passed -->
                            @if($isEnrolled->is_passed)
                                @if($isEnrolled->certificate_link)
                                    <a href="{{ $isEnrolled->certificate_link }}" target="_blank" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl text-center text-xs transition-colors flex items-center justify-center gap-2 shadow-md">
                                        <i class="fa-solid fa-award text-sm"></i> Unduh Sertifikat (Link)
                                    </a>
                                @elseif($isEnrolled->certificate_path)
                                    <a href="{{ asset('storage/' . $isEnrolled->certificate_path) }}" target="_blank" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl text-center text-xs transition-colors flex items-center justify-center gap-2 shadow-md">
                                        <i class="fa-solid fa-file-pdf text-sm"></i> Unduh Sertifikat (PDF)
                                    </a>
                                @endif
                            @endif
                        </div>
                    @else
                        <!-- Registration Form -->
                        <div class="flex flex-col gap-4">
                            <div class="text-xs text-slate-500 leading-relaxed">
                                Anda belum terdaftar di program batch belajar ini. Silakan klik tombol di bawah untuk mendaftar.
                            </div>

                            <div class="bg-white border border-slate-150 rounded-2xl p-4 flex flex-col gap-2 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-400 font-medium">Batas Kuota:</span>
                                    <strong class="text-slate-800 font-bold">{{ $batch->quota ?? 'Unlimited' }}</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400 font-medium">Sisa Kuota:</span>
                                    <strong class="text-slate-800 font-bold">{{ $remainingQuota !== null ? $remainingQuota : 'Tersedia' }}</strong>
                                </div>
                            </div>

                            @if($batch->status === 'completed')
                                <button disabled class="w-full bg-slate-200 text-slate-400 font-bold py-3 rounded-xl text-xs cursor-not-allowed">
                                    Pendaftaran Ditutup
                                </button>
                            @else
                                <form method="POST" action="{{ route('batches.register', $batch->slug) }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-xs transition-all shadow-md shadow-gemar-gold-500/10">
                                        <i class="fa-solid fa-user-plus mr-1"></i> Daftar Sekarang
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </section>
@endsection
