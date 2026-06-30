@extends('layouts.admin')

@section('page_title', 'Laporan & Analytics Sistem')

@section('styles')
    <style>
        @media print {
            aside, header, nav, button, a, form, .no-print {
                display: none !important;
            }
            main, .print-container {
                display: block !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                background: white !important;
            }
            .bg-slate-100 {
                background-color: white !important;
            }
            .border {
                border-color: #cbd5e1 !important;
            }
        }
    </style>
@endsection

@section('admin_content')
    <div class="flex flex-col gap-8 print-container">
        
        <!-- Action Toolbar -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4 no-print">
            <div>
                <h3 class="font-heading font-bold text-slate-800 text-sm"><i class="fa-solid fa-file-invoice-dollar text-gemar-gold-500 mr-2"></i> Ekspor Laporan</h3>
                <p class="text-xs text-slate-400 mt-1">Unduh rekapitulasi data sistem dalam format Excel/CSV atau cetak langsung ke PDF.</p>
            </div>
            
            <div class="flex flex-wrap gap-2.5 w-full sm:w-auto justify-end">
                <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fa-solid fa-print"></i> Cetak Laporan / PDF
                </button>
                <a href="{{ route('admin.reports.export.members') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fa-solid fa-file-excel"></i> Ekspor CSV Member
                </a>
                <a href="{{ route('admin.reports.export.batches') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fa-solid fa-file-csv"></i> Ekspor CSV Batch
                </a>
            </div>
        </div>

        <!-- Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Approved Members -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0 text-lg">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-extrabold block uppercase tracking-wider">Member Aktif</span>
                    <strong class="text-2xl font-extrabold text-slate-800">{{ $membersApproved }}</strong>
                    <span class="text-[9px] text-slate-400 block mt-0.5">Dari total: {{ $totalMembers }} member</span>
                </div>
            </div>

            <!-- Pending Members -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 text-lg">
                    <i class="fa-solid fa-user-clock animate-pulse"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-extrabold block uppercase tracking-wider">Menunggu Verifikasi</span>
                    <strong class="text-2xl font-extrabold text-slate-800">{{ $membersPending }}</strong>
                    <span class="text-[9px] text-slate-400 block mt-0.5">Perlu tindakan segera</span>
                </div>
            </div>

            <!-- Learning contents -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-lg">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-extrabold block uppercase tracking-wider">Modul Ruang Belajar</span>
                    <strong class="text-2xl font-extrabold text-slate-800">{{ $totalContents }}</strong>
                    <span class="text-[9px] text-slate-400 block mt-0.5">Konten materi aktif</span>
                </div>
            </div>

            <!-- Certificates Issued -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 text-lg">
                    <i class="fa-solid fa-award animate-bounce"></i>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-extrabold block uppercase tracking-wider">Sertifikat Terbit</span>
                    <strong class="text-2xl font-extrabold text-slate-800">{{ $totalCertificates }}</strong>
                    <span class="text-[9px] text-slate-400 block mt-0.5">Diberikan kepada lulusan</span>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 no-print">
            <!-- Line Chart: Signup Timeline -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h4 class="font-heading font-bold text-slate-800 text-sm mb-4"><i class="fa-solid fa-chart-line text-gemar-gold-500 mr-1.5"></i> Pertumbuhan Registrasi Member (Tahun {{ date('Y') }})</h4>
                <div class="h-64">
                    <canvas id="signupChart"></canvas>
                </div>
            </div>

            <!-- Bar Chart: Province Spread -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h4 class="font-heading font-bold text-slate-800 text-sm mb-4"><i class="fa-solid fa-chart-pie text-gemar-gold-500 mr-1.5"></i> Sebaran Wilayah Provinsi Member</h4>
                <div class="h-64">
                    <canvas id="provinceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Details Tables Section -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <!-- Batch Learning Stats (2 Cols on XL) -->
            <div class="xl:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="mb-6 pb-2 border-b border-slate-150">
                    <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Laporan Program Batch Learning</h3>
                    <p class="text-xs text-slate-400 mt-1">Daftar kelas intensif beserta pencapaian nilai kelulusan rata-rata peserta.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider bg-slate-50">
                                <th class="py-2.5 pl-3">Nama Batch</th>
                                <th class="py-2.5">Total Peserta</th>
                                <th class="py-2.5 text-center">Lulus (✓)</th>
                                <th class="py-2.5 text-center">Gagal (✗)</th>
                                <th class="py-2.5 text-right pr-3">Rata-rata Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-650">
                            @forelse($batches as $b)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-3.5 pl-3 font-bold text-slate-800">{{ $b->name }}</td>
                                    <td class="py-3.5 font-bold text-slate-700">{{ $b->participants_count }} Siswa</td>
                                    <td class="py-3.5 text-center text-green-700 font-bold bg-green-50/20">{{ $b->passed_count }}</td>
                                    <td class="py-3.5 text-center text-red-600 font-bold bg-red-50/20">{{ $b->failed_count }}</td>
                                    <td class="py-3.5 text-right pr-3 font-mono font-bold text-gemar-gold-600">{{ number_format($b->average_score, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-slate-400">Belum ada program batch berjalan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ruang Belajar Categories Spread (1 Col on XL) -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="mb-6 pb-2 border-b border-slate-150">
                    <h3 class="font-heading font-bold text-slate-800 text-sm uppercase tracking-wider"><i class="fa-solid fa-folder-open text-gemar-gold-500 mr-1.5"></i> Konten Ruang Belajar</h3>
                    <p class="text-[10px] text-slate-400 mt-1">Distribusi jumlah modul per kategori belajar aktif.</p>
                </div>

                <div class="overflow-x-auto flex-grow flex flex-col gap-4">
                    @forelse($categorySpread as $cs)
                        <div class="flex items-center justify-between text-xs bg-slate-50 border border-slate-100 rounded-2xl p-4">
                            <div class="flex flex-col">
                                <strong class="text-slate-800 font-bold">{{ $cs->name }}</strong>
                                <span class="text-[10px] text-slate-400 font-mono mt-0.5">/ruang-belajar/{{ $cs->slug }}</span>
                            </div>
                            <span class="bg-gemar-navy-950 text-white font-mono font-bold px-3 py-1 rounded-lg text-xs">{{ $cs->contents_count }} Materi</span>
                        </div>
                    @empty
                        <span class="text-xs text-slate-400 text-center py-8">Belum ada kategori materi.</span>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <!-- ChartJS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Signups Growth Line Chart
            const ctx1 = document.getElementById('signupChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Registrasi Member Baru',
                        data: {!! json_encode($chartSignups) !!},
                        borderColor: '#0f172a', // navy
                        backgroundColor: 'rgba(15, 23, 42, 0.03)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#f59e0b', // gold
                        pointBorderColor: '#0f172a',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: { font: { size: 10 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10 } }
                        }
                    }
                }
            });

            // 2. Province Doughnut Chart
            const ctx2 = document.getElementById('provinceChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartProvLabels) !!},
                    datasets: [{
                        data: {!! json_encode($chartProvData) !!},
                        backgroundColor: [
                            '#0f172a', // Navy
                            '#f59e0b', // Gold
                            '#3b82f6', // Blue
                            '#10b981', // Emerald
                            '#8b5cf6', // Purple
                            '#94a3b8'  // Slate
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                font: { size: 10 },
                                boxWidth: 12
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
