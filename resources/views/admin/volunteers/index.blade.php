@extends('layouts.admin')

@section('page_title', 'Kelola Relawan (Volunteers)')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between" x-data="{ activeMotivation: null }">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-user-group text-gemar-gold-500 mr-2"></i> Daftar Aplikasi Relawan</h3>
            <p class="text-xs text-slate-400 mt-1">Review pendaftaran relawan pemuda GEMAR dan berikan persetujuan akses program.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Nama Relawan</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Telepon</th>
                        <th class="pb-3">Alamat</th>
                        <th class="pb-3">CV / Berkas</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($volunteers as $vol)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-semibold text-slate-800">
                                <div>{{ $vol->name }}</div>
                                <button @click="activeMotivation = @js($vol->motivation)" class="text-[10px] text-gemar-gold-600 hover:underline font-bold mt-1 block flex items-center gap-1">
                                    <i class="fa-regular fa-comment-dots text-xs"></i> Lihat Motivasi
                                </button>
                            </td>
                            <td class="py-4 font-mono">{{ $vol->email }}</td>
                            <td class="py-4 font-mono">{{ $vol->phone }}</td>
                            <td class="py-4 max-w-xs truncate">{{ $vol->address }}</td>
                            <td class="py-4">
                                @if($vol->cv_path)
                                    <a href="{{ asset('storage/' . $vol->cv_path) }}" target="_blank" class="text-blue-600 hover:underline font-bold flex items-center gap-1">
                                        <i class="fa-solid fa-file-pdf"></i> Unduh CV
                                    </a>
                                @else
                                    <span class="text-slate-400">Tidak Melampirkan CV</span>
                                @endif
                            </td>
                            <td class="py-4 text-slate-800 font-medium">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $vol->status === 'approved' ? 'bg-green-150 text-green-700' : ($vol->status === 'pending' ? 'bg-amber-150 text-amber-700' : 'bg-red-150 text-red-700') }}">
                                    {{ $vol->status }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($vol->status === 'pending')
                                        <form action="{{ route('admin.volunteers.approve', $vol->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-3 py-1.5 rounded-lg text-[10px] transition-all">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.volunteers.reject', $vol->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold px-3 py-1.5 rounded-lg text-[10px] transition-all" onclick="return confirm('Apakah Anda yakin ingin menolak pendaftar ini?')">
                                                Reject
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.volunteers.destroy', $vol->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-slate-50 border border-slate-150 rounded-xl hover:border-red-500 hover:text-red-500 transition-all" onclick="return confirm('Apakah Anda yakin ingin menghapus data pendaftar ini?')">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada pendaftaran relawan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- MOTIVATION POPUP MODAL (AlpineJS) -->
        <div x-show="activeMotivation !== null" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl relative" @click.away="activeMotivation = null">
                <button @click="activeMotivation = null" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
                <h3 class="font-heading font-extrabold text-slate-800 text-base mb-4"><i class="fa-regular fa-comment-dots text-gemar-gold-500 mr-1.5"></i> Motivasi Relawan</h3>
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-slate-700 text-xs leading-relaxed max-h-60 overflow-y-auto" x-text="activeMotivation"></div>
                <div class="mt-6 text-right">
                    <button @click="activeMotivation = null" class="bg-gemar-navy-950 text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection
