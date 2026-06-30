@extends('layouts.admin')

@section('page_title', 'Kelola Donasi & Campaign')

@section('admin_content')
    <!-- CAMPAIGN SECTION -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between mb-8">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-hand-holding-heart text-gemar-gold-500 mr-2"></i> Daftar Campaign Donasi</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola program penggalangan dana aktif untuk yayasan.</p>
            </div>
            <a href="{{ route('admin.donation-campaigns.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Campaign
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Foto</th>
                        <th class="pb-3">Judul Campaign</th>
                        <th class="pb-3">Target</th>
                        <th class="pb-3">Terkumpul</th>
                        <th class="pb-3">Selesai Pada</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($campaigns as $camp)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($camp->photo)
                                    <img src="{{ $camp->photo }}" alt="{{ $camp->title }}" class="w-12 h-12 object-cover rounded-xl border border-slate-150">
                                @else
                                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-solid fa-hand-holding-dollar"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $camp->title }}</td>
                            <td class="py-4 font-bold text-slate-700">Rp {{ number_format($camp->target_amount, 0, ',', '.') }}</td>
                            <td class="py-4 text-green-650 font-bold">
                                Rp {{ number_format($camp->raised_amount, 0, ',', '.') }}
                                <div class="w-24 bg-slate-150 h-1.5 rounded-full overflow-hidden mt-1">
                                    <div class="bg-gemar-gold-500 h-full rounded-full" style="width: {{ $camp->target_amount > 0 ? min(100, ($camp->raised_amount / $camp->target_amount) * 100) : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 text-slate-400">{{ $camp->end_date ? \Carbon\Carbon::parse($camp->end_date)->format('d M Y') : '-' }}</td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $camp->status === 'active' ? 'bg-green-150 text-green-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $camp->status }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.donation-campaigns.edit', $camp->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.donation-campaigns.destroy', $camp->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-red-500 hover:text-red-500 transition-all">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada campaign donasi. Silakan buat campaign baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TRANSACTIONS / DONATIONS LIST -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-list-check text-gemar-gold-500 mr-2"></i> Riwayat Donasi Masuk</h3>
            <p class="text-xs text-slate-400 mt-1">Verifikasi bukti transfer donasi dari donatur sebelum masuk ke dalam saldo campaign.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Donatur</th>
                        <th class="pb-3">Campaign</th>
                        <th class="pb-3">Nominal</th>
                        <th class="pb-3">Metode / Bank</th>
                        <th class="pb-3">Bukti</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($donations as $donation)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-semibold text-slate-800">
                                <div>{{ $donation->contributor_name }}</div>
                                <div class="text-[10px] text-slate-455 font-normal">{{ $donation->contributor_email }} {{ $donation->contributor_phone ? '| ' . $donation->contributor_phone : '' }}</div>
                            </td>
                            <td class="py-4 text-slate-500 max-w-xs truncate">{{ $donation->campaign->title ?? 'Umum (Tanpa Campaign)' }}</td>
                            <td class="py-4 font-extrabold text-slate-800">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                            <td class="py-4 uppercase font-semibold text-[10px]">{{ str_replace('_', ' ', $donation->payment_method) }} @if($donation->bank_name) ({{ $donation->bank_name }}) @endif</td>
                            <td class="py-4">
                                @if($donation->proof_of_payment)
                                    <a href="{{ asset('storage/' . $donation->proof_of_payment) }}" target="_blank" class="text-gemar-gold-600 hover:underline font-bold flex items-center gap-1">
                                        <i class="fa-regular fa-image text-sm"></i> Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $donation->status === 'verified' ? 'bg-green-150 text-green-700' : ($donation->status === 'pending' ? 'bg-amber-150 text-amber-700' : 'bg-red-150 text-red-700') }}">
                                    {{ $donation->status }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                @if($donation->status === 'pending')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <form action="{{ route('admin.donations.verify', $donation->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-3 py-1.5 rounded-lg text-[10px] transition-all">
                                                <i class="fa-solid fa-check mr-1"></i> Verify
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.donations.reject', $donation->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menolak donasi ini?')" class="bg-red-500 hover:bg-red-600 text-white font-bold px-3 py-1.5 rounded-lg text-[10px] transition-all">
                                                <i class="fa-solid fa-xmark mr-1"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                @elseif($donation->status === 'verified')
                                    <form action="{{ route('admin.donations.reject', $donation->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan verifikasi donasi ini?')" class="text-red-500 hover:underline text-[10px] font-bold">
                                            Batalkan Verifikasi
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.donations.verify', $donation->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:underline text-[10px] font-bold">
                                            Verifikasi Ulang
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada donasi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
