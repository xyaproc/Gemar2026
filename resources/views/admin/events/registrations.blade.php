@extends('layouts.admin')

@section('page_title', 'Registrasi Peserta: ' . $event->name)

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-200">
            <div>
                <a href="{{ route('admin.events.index') }}" class="text-xs font-bold text-gemar-gold-600 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar Event</a>
                <h3 class="font-heading font-bold text-lg text-slate-800 mt-2"><i class="fa-solid fa-users text-gemar-gold-500 mr-2"></i> Daftar Pendaftar Event</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola data pendaftaran peserta untuk event ini.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Nama Peserta</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Telepon</th>
                        <th class="pb-3">Instansi / Organisasi</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($registrations as $reg)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-semibold text-slate-800">{{ $reg->name }}</td>
                            <td class="py-4 font-mono">{{ $reg->email }}</td>
                            <td class="py-4 font-mono">{{ $reg->phone }}</td>
                            <td class="py-4">{{ $reg->organization ?? '-' }}</td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $reg->status === 'attended' ? 'bg-green-150 text-green-700' : ($reg->status === 'registered' ? 'bg-blue-150 text-blue-700' : 'bg-red-150 text-red-700') }}">
                                    {{ $reg->status }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <form action="{{ route('admin.events.registrations.status', $reg->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-[10px] rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-gemar-gold-500">
                                        <option value="registered" {{ $reg->status === 'registered' ? 'selected' : '' }}>Registered</option>
                                        <option value="attended" {{ $reg->status === 'attended' ? 'selected' : '' }}>Attended</option>
                                        <option value="cancelled" {{ $reg->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada peserta yang mendaftar untuk event ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
