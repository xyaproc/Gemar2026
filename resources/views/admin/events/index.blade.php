@extends('layouts.admin')

@section('page_title', 'Kelola Event Kegiatan')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-calendar-days text-gemar-gold-500 mr-2"></i> Daftar Event</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola agenda event kepemudaan dan aksi sosial yayasan.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Event
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Foto</th>
                        <th class="pb-3">Nama Event</th>
                        <th class="pb-3">Program</th>
                        <th class="pb-3">Jadwal</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Peserta</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($events as $event)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($event->photo)
                                    <img src="{{ $event->photo }}" alt="{{ $event->name }}" class="w-12 h-12 object-cover rounded-xl border border-slate-150">
                                @else
                                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-regular fa-calendar-days"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $event->name }}</td>
                            <td class="py-4 text-slate-500">{{ $event->program->name ?? 'Stand-Alone' }}</td>
                            <td class="py-4 text-slate-400 font-medium">
                                <div class="text-slate-600 font-semibold">{{ $event->start_date->format('d M Y') }}</div>
                                <div>{{ $event->start_date->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                    {{ $event->status === 'running' ? 'bg-green-150 text-green-700' : ($event->status === 'upcoming' ? 'bg-blue-150 text-blue-700' : 'bg-slate-200 text-slate-600') }}">
                                    {{ $event->status }}
                                </span>
                            </td>
                            <td class="py-4">
                                <a href="{{ route('admin.events.registrations', $event->id) }}" class="text-gemar-gold-600 hover:underline font-bold">
                                    <i class="fa-solid fa-users mr-1"></i> {{ $event->registrations->count() }} Orang
                                </a>
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini beserta pendaftarnya?')">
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
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada agenda event. Silakan buat event baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
