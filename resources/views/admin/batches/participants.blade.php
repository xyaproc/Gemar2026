@extends('layouts.admin')

@section('page_title', 'Input Nilai & Sertifikat Peserta')

@section('admin_content')
    <div class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('admin.batches.index') }}" class="text-xs font-bold text-slate-500 hover:text-gemar-gold-600 transition-colors flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Batch
            </a>
            <h2 class="font-heading font-extrabold text-lg text-slate-800 mt-2">Peserta Batch: {{ $batch->name }}</h2>
        </div>
        <div class="text-xs bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-2xl font-bold flex flex-col gap-0.5 text-slate-700">
            <span>KKM Kelulusan: <strong class="text-gemar-gold-600 font-extrabold font-mono text-sm">{{ $batch->passing_grade }}</strong></span>
            <span class="text-[10px] text-slate-450 mt-0.5">Total Sesi: {{ $batch->sessions->count() }} | Total Bobot: {{ $batch->sessions->sum('max_score') }}</span>
        </div>
    </div>

    <!-- Main Card Container -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between" x-data="{
        activeCertificateParticipant: null,
        certificateLink: '',
        openCertModal(part) {
            this.activeCertificateParticipant = part;
            this.certificateLink = part.certificate_link || '';
        }
    }">
        <div class="mb-6 pb-2 border-b border-slate-150">
            <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-graduation-cap text-gemar-gold-500 mr-2"></i> Pengisian Nilai & Penerbitan Sertifikat</h3>
            <p class="text-xs text-slate-450 mt-1">Isi nilai tiap sesi, tekan tombol <strong>Simpan Nilai</strong> di baris masing-masing, sistem akan otomatis mengakumulasikan total skor dan kelulusan.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-3 rounded-2xl flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-lg flex-shrink-0"></i>
                <span class="text-xs font-semibold">Gagal menyimpan: {{ $errors->first() }}</span>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse min-w-[900px]">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider bg-slate-50">
                        <th class="py-3 pl-4">Informasi Peserta</th>
                        <th class="py-3 text-center">Status</th>
                        
                        <!-- Dynamic Session Columns -->
                        @foreach($batch->sessions as $session)
                            <th class="py-3 text-center max-w-[120px]">
                                <span class="block truncate" title="{{ $session->name }}">{{ $session->name }}</span>
                                <span class="block text-[9px] text-slate-400 font-bold font-mono">Max: {{ $session->max_score }}</span>
                            </th>
                        @endforeach
                        
                        <th class="py-3 text-center">Total Nilai</th>
                        <th class="py-3 text-center">Kelulusan</th>
                        <th class="py-3 pr-4 text-right">Aksi & Sertifikat</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($batch->participants as $part)
                        @php
                            $keyedScores = $part->scores->keyBy('batch_session_id');
                        @endphp
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <!-- Name / Instansi -->
                            <td class="py-4 pl-4 font-bold text-slate-800">
                                {{ $part->member->full_name }}
                                <span class="block text-[9px] text-slate-400 font-medium font-mono mt-0.5">{{ $part->member->user->email }}</span>
                                <span class="block text-[9px] text-slate-400 font-medium mt-0.5">Instansi: {{ $part->member->institution }}</span>
                            </td>

                            <!-- Registration Status -->
                            <td class="py-4 text-center">
                                <form method="POST" action="/admin/batches/{{ $batch->id }}/participants/{{ $part->id }}/status">
                                    @csrf
                                    <select name="registration_status" onchange="this.form.submit()"
                                            class="bg-slate-100 border-none rounded-lg px-2 py-1 text-[10px] font-bold text-slate-700 focus:ring-gemar-gold-500">
                                        <option value="registered" {{ $part->registration_status === 'registered' ? 'selected' : '' }}>Terdaftar</option>
                                        <option value="withdrawn" {{ $part->registration_status === 'withdrawn' ? 'selected' : '' }}>Mengundurkan Diri</option>
                                        <option value="blacklisted" {{ $part->registration_status === 'blacklisted' ? 'selected' : '' }}>Dikeluarkan</option>
                                    </select>
                                </form>
                            </td>

                            <!-- Grading Form Row -->
                            <form method="POST" action="/admin/batches/{{ $batch->id }}/participants/{{ $part->id }}/score">
                                @csrf
                                
                                <!-- Dynamic Session Score Inputs -->
                                @foreach($batch->sessions as $session)
                                    @php
                                        $scoreEntry = $keyedScores->get($session->id);
                                        $scoreVal = $scoreEntry ? $scoreEntry->score : '';
                                    @endphp
                                    <td class="py-4 text-center max-w-[120px]">
                                        <input type="number" step="0.1" name="scores[{{ $session->id }}]" value="{{ old('scores.'.$session->id, $scoreVal) }}" max="{{ $session->max_score }}" placeholder="-"
                                               class="w-16 bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded px-1.5 py-1 text-center text-xs transition-all font-mono font-bold">
                                    </td>
                                @endforeach

                                <!-- Total Score -->
                                <td class="py-4 text-center font-mono font-bold text-slate-800 text-sm">
                                    {{ $part->total_score }}
                                </td>

                                <!-- Graduation status -->
                                <td class="py-4 text-center">
                                    @if($batch->status === 'completed')
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                            {{ $part->is_passed ? 'bg-green-150 text-green-700' : 'bg-red-150 text-red-700' }}">
                                            {{ $part->is_passed ? 'Lulus' : 'Tidak Lulus' }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-150 text-blue-700">
                                            Berjalan
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions & Save -->
                                <td class="py-4 pr-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="submit" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-2.5 py-1.5 rounded-lg text-[9px] transition-colors flex-shrink-0">
                                            Simpan Nilai
                                        </button>
                                        
                                        @if($part->is_passed)
                                            <button type="button" @click="openCertModal({{ json_encode($part) }})"
                                                    class="bg-purple-100 hover:bg-purple-200 text-purple-800 font-bold px-2 py-1.5 rounded-lg text-[9px] transition-colors flex items-center gap-1 flex-shrink-0">
                                                <i class="fa-solid fa-award"></i>
                                                {{ $part->certificate_link || $part->certificate_path ? 'Sertifikat ✓' : 'Sertifikat' }}
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </form>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 5 + $batch->sessions->count() }}" class="text-center py-8 text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada member yang mendaftar ke batch program ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- CERTIFICATE UPLOAD MODAL (AlpineJS) -->
        <div x-show="activeCertificateParticipant !== null" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl relative" @click.away="activeCertificateParticipant = null">
                <!-- Close -->
                <button @click="activeCertificateParticipant = null" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <h3 class="font-heading font-extrabold text-slate-800 text-base mb-4 border-b border-slate-200 pb-2">
                    <i class="fa-solid fa-award text-purple-600 mr-1.5"></i> Penerbitan Sertifikat Kelulusan
                </h3>

                <p class="text-xs text-slate-500 leading-relaxed mb-4" x-text="'Unggah sertifikat resmi untuk peserta: ' + activeCertificateParticipant?.member?.full_name"></p>

                <!-- Forms -->
                <form :action="'/admin/batches/{{ $batch->id }}/participants/' + activeCertificateParticipant?.id + '/certificate'" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                    @csrf
                    
                    <!-- Link Sertifikat -->
                    <div>
                        <label for="certificate_link" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Link URL Sertifikat (Google Drive/Lainnya)</label>
                        <input type="url" name="certificate_link" id="certificate_link" x-model="certificateLink" placeholder="https://drive.google.com/xxxxxx"
                               class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all font-mono">
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="h-px bg-slate-100 flex-grow"></div>
                        <span class="text-[9px] uppercase font-bold text-slate-350">Atau</span>
                        <div class="h-px bg-slate-100 flex-grow"></div>
                    </div>

                    <!-- Upload PDF -->
                    <div>
                        <label for="certificate_file" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Unggah PDF Sertifikat</label>
                        <input type="file" name="certificate_file" id="certificate_file" accept="application/pdf,image/*"
                               class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-1.5 text-xs transition-all">
                        <span class="text-[9px] text-slate-450 mt-1 block">Format diperbolehkan: PDF, JPG, PNG. Maksimal: 5 MB.</span>

                        <div class="mt-2 text-[10px] text-slate-500" x-show="activeCertificateParticipant?.certificate_path">
                            <span class="text-green-600 font-bold"><i class="fa-solid fa-circle-check"></i> File sertifikat sebelumnya sudah diunggah.</span>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 rounded-xl text-xs shadow-xs transition-colors">Simpan Sertifikat</button>
                        <button type="button" @click="activeCertificateParticipant = null" class="border border-slate-200 text-slate-650 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-50 transition-colors px-4">Batal</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
