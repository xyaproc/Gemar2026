@extends('layouts.admin')

@section('page_title', 'User & Role Management')

@section('admin_content')
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-heading font-bold text-base text-slate-800"><i class="fa-solid fa-user-shield text-gemar-gold-500 mr-2"></i> Daftar User Admin</h3>
                <p class="text-xs text-slate-400 mt-1">Kelola data administrator sistem serta hak akses peran masing-masing staff.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="bg-gemar-navy-950 hover:bg-gemar-navy-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah User Admin
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                        <th class="pb-3 pl-4">Nama User</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Role / Hak Akses</th>
                        <th class="pb-3">Tanggal Dibuat</th>
                        <th class="pb-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse($users as $user)
                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                            <td class="py-4 pl-4 font-semibold text-slate-800">{{ $user->name }}</td>
                            <td class="py-4 font-mono">{{ $user->email }}</td>
                            <td class="py-4 text-slate-550 font-bold uppercase text-[9px]">
                                @foreach($user->roles as $role)
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-gemar-navy-900 text-gemar-gold-500 mr-1">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-4 text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-4 pr-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-gemar-gold-500 hover:text-gemar-gold-600 transition-all">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    @if($user->id !== auth()->user()->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-slate-50 border border-slate-150 rounded-xl hover:border-red-500 hover:text-red-500 transition-all">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400">Belum ada user terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
