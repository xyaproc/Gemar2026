@extends('layouts.admin')

@section('page_title', 'Kelola Testimoni Alumni & Mitra')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-regular fa-comment-dots text-gemar-gold-500 mr-2"></i> Daftar Testimoni</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola ulasan/testimoni positif dari penerima manfaat program atau mitra kolaborasi.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Testimoni
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Foto</th>
                        <th class="pb-3">Nama Klien</th>
                        <th class="pb-3">Jabatan / Peran</th>
                        <th class="pb-3">Kutipan Quote</th>
                        <th class="pb-3">Rating</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($testimonials as $testi)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4">
                                @if($testi->photo)
                                    <img src="{{ $testi->photo }}" alt="{{ $testi->client_name }}" class="w-10 h-10 object-cover rounded-full border border-slate-150">
                                @else
                                    <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center border border-slate-150 text-slate-400">
                                        <i class="fa-regular fa-user"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold text-slate-800">{{ $testi->client_name }}</td>
                            <td class="py-4 text-slate-550 font-medium">{{ $testi->role_or_title ?? '-' }}</td>
                            <td class="py-4 max-w-xs truncate italic text-slate-500">"{{ $testi->quote }}"</td>
                            <td class="py-4 text-gemar-gold-500 font-bold">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa-{{ $i <= $testi->rating ? 'solid' : 'regular' }} fa-star text-[10px]"></i>
                                @endfor
                            </td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.testimonials.edit', $testi->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?')">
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
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada testimoni terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
