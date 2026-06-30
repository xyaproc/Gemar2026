@extends('layouts.admin')

@section('page_title', 'Dashboard Ringkasan Analytics')

@section('admin_content')
    <!-- Statistics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-heart-pulse text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Program</span>
                <strong class="text-2xl font-extrabold text-slate-800">{{ $totalPrograms }}</strong>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-calendar-check text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Event</span>
                <strong class="text-2xl font-extrabold text-slate-800">{{ $totalEvents }}</strong>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-regular fa-newspaper text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Berita</span>
                <strong class="text-2xl font-extrabold text-slate-800">{{ $totalNews }}</strong>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-basket-shopping text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Produk</span>
                <strong class="text-2xl font-extrabold text-slate-800">{{ $totalProducts }}</strong>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-user-group text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Relawan</span>
                <strong class="text-2xl font-extrabold text-slate-800">{{ $totalVolunteers }}</strong>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-hand-holding-dollar text-xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Donasi</span>
                <strong class="text-base font-extrabold text-slate-800 block truncate">Rp {{ number_format($totalDonations / 1000, 0, ',', '.') }}K</strong>
            </div>
        </div>
    </div>

    <!-- Analytics Chart Section -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm mb-8">
        <h3 class="font-heading font-bold text-lg text-slate-800 mb-6"><i class="fa-solid fa-chart-line text-gemar-gold-500 mr-2"></i> Grafik Tren Donasi Bulanan (Tahun {{ date('Y') }})</h3>
        <div class="h-80">
            <canvas id="donationChart"></canvas>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Donations Table -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="mb-6 flex justify-between items-center">
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-wallet text-gemar-gold-500 mr-2"></i> Donasi Terbaru</h3>
                <a href="/admin/donations" class="text-xs font-bold text-gemar-gold-600 hover:underline">Kelola Donasi</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3">Donatur</th>
                            <th class="pb-3">Jumlah</th>
                            <th class="pb-3">Metode</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($recentDonations as $don)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-3 font-semibold">{{ $don->contributor_name }}</td>
                                <td class="py-3 font-bold text-slate-800">Rp {{ number_format($don->amount, 0, ',', '.') }}</td>
                                <td class="py-3 uppercase">{{ $don->payment_method }}</td>
                                <td class="py-3">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                        {{ $don->status === 'verified' ? 'bg-green-150 text-green-700' : ($don->status === 'pending' ? 'bg-amber-150 text-amber-700' : 'bg-red-150 text-red-700') }}">
                                        {{ $don->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-400">Belum ada donasi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Volunteers Table -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="mb-6 flex justify-between items-center">
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-users text-gemar-gold-500 mr-2"></i> Pendaftar Relawan</h3>
                <a href="/admin/volunteers" class="text-xs font-bold text-gemar-gold-600 hover:underline">Kelola Relawan</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                            <th class="pb-3">Nama</th>
                            <th class="pb-3">Kontak</th>
                            <th class="pb-3">Domisili</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @forelse($recentVolunteers as $vol)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="py-3 font-semibold">{{ $vol->name }}</td>
                                <td class="py-3 font-mono">{{ $vol->phone }}</td>
                                <td class="py-3">{{ Str::limit($vol->address, 30) }}</td>
                                <td class="py-3">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                        {{ $vol->status === 'approved' ? 'bg-green-150 text-green-700' : ($vol->status === 'pending' ? 'bg-amber-150 text-amber-700' : 'bg-red-150 text-red-700') }}">
                                        {{ $vol->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-400">Belum ada relawan mendaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- ChartJS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('donationChart').getContext('2d');
            const donationChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Donasi Terkumpul (Rupiah)',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#f59e0b', // gold
                        backgroundColor: 'rgba(245, 158, 11, 0.05)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#0f172a', // navy
                        pointBorderColor: '#f59e0b',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#e2e8f0'
                            },
                            ticks: {
                                font: {
                                    size: 10
                                },
                                callback: function(value, index, values) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000) + ' Jt';
                                    } else if (value >= 1000) {
                                        return 'Rp ' + (value / 1000) + ' Rb';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
