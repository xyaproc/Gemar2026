@extends('layouts.admin')

@section('page_title', 'Verifikasi Member Baru')

@section('admin_content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8" x-data="{ 
        detailMember: null, 
        actionNotes: '', 
        showRejectConfirm: false,
        openDetail(member) {
            this.detailMember = member;
            this.actionNotes = member.admin_notes || '';
            this.showRejectConfirm = false;
        }
    }">
        <!-- Left Side: Table & Filters (2 Cols on XL) -->
        <div class="xl:col-span-2 flex flex-col gap-6">
            
            <!-- Filters Card -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h3 class="font-heading font-bold text-slate-800 text-sm mb-4"><i class="fa-solid fa-filter text-gemar-gold-500 mr-1.5"></i> Filter Pendaftaran</h3>
                <form method="GET" action="{{ route('admin.members.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Status</label>
                        <select name="status" id="status" class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <!-- Provinsi -->
                    <div>
                        <label for="province" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Provinsi</label>
                        <select name="province" id="province" class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all">
                            <option value="">Semua Provinsi</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}" {{ request('province') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Instansi -->
                    <div>
                        <label for="institution" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Cari Instansi</label>
                        <input type="text" name="institution" id="institution" value="{{ request('institution') }}" placeholder="Sekolah / Kampus..."
                               class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-2 text-xs transition-all">
                    </div>

                    <!-- Date range -->
                    <div class="sm:col-span-2 md:col-span-1">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Aksi Filter</label>
                        <div class="flex gap-2">
                            <button type="submit" class="w-full bg-gemar-navy-950 text-white font-bold py-2 rounded-xl text-xs hover:bg-gemar-navy-900 transition-colors shadow-xs">Apply</button>
                            <a href="{{ route('admin.members.index') }}" class="w-full border border-slate-200 text-center text-slate-600 font-bold py-2 rounded-xl text-xs hover:bg-slate-50 transition-colors flex items-center justify-center">Reset</a>
                        </div>
                    </div>

                    <!-- Date Inputs -->
                    <div class="sm:col-span-2 grid grid-cols-2 gap-3 mt-1">
                        <div>
                            <label for="start_date" class="block text-[9px] font-bold uppercase text-slate-400">Dari Tanggal</label>
                            <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                                   class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-1.5 text-xs transition-all">
                        </div>
                        <div>
                            <label for="end_date" class="block text-[9px] font-bold uppercase text-slate-400">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                                   class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-3 py-1.5 text-xs transition-all">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Members List Card -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="mb-4 pb-2 border-b border-slate-150">
                    <h3 class="font-heading font-bold text-slate-800 text-base"><i class="fa-solid fa-users-viewfinder text-gemar-gold-500 mr-2"></i> Calon Member</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-150 text-slate-400 font-extrabold uppercase tracking-wider">
                                <th class="pb-3 pl-4">Nama Lengkap</th>
                                <th class="pb-3">Provinsi / Kota</th>
                                <th class="pb-3">Instansi</th>
                                <th class="pb-3 text-center">Bukti Follow IG</th>
                                <th class="pb-3">Tanggal Daftar</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3 pr-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-600">
                            @forelse($members as $m)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 pl-4 font-bold text-slate-800">
                                        {{ $m->full_name }}
                                        <span class="block text-[10px] text-slate-400 font-mono font-medium mt-0.5">{{ $m->user->email }}</span>
                                    </td>
                                    <td class="py-4">
                                        {{ $m->province }}
                                        <span class="block text-[10px] text-slate-450 mt-0.5">{{ $m->city_domicile }}</span>
                                    </td>
                                    <td class="py-4">{{ $m->institution }}</td>
                                    
                                    <!-- Bukti Column -->
                                    <td class="py-4 text-center">
                                        @if($m->proof_image)
                                            <div class="inline-block relative group w-14 h-14 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 cursor-pointer shadow-xs" 
                                                 @click="openDetail({{ json_encode($m) }})">
                                                <img src="{{ asset('storage/' . $m->proof_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                                <div class="absolute inset-0 bg-black/35 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                                                    <i class="fa-solid fa-magnifying-glass-plus text-white text-[10px]"></i>
                                                </div>
                                            </div>
                                        @endif
                                        @if($m->proof_link)
                                            <div class="mt-1">
                                                <a href="{{ $m->proof_link }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] text-blue-600 hover:text-blue-800 font-bold bg-blue-50 px-2 py-0.5 rounded-md transition-colors border border-blue-100">
                                                    <i class="fa-solid fa-link text-[8px]"></i> Link
                                                </a>
                                            </div>
                                        @endif
                                        @if(!$m->proof_image && !$m->proof_link)
                                            <span class="text-slate-400 text-[10px] italic">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td class="py-4">{{ $m->created_at->format('d M Y - H:i') }}</td>
                                    <td class="py-4 font-semibold">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                            {{ $m->status === 'approved' ? 'bg-green-150 text-green-700' : ($m->status === 'pending' ? 'bg-amber-150 text-amber-700' : 'bg-red-150 text-red-700') }}">
                                            {{ $m->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 pr-4 text-right">
                                        <div class="flex flex-col items-end gap-1.5 justify-end">
                                            <button @click="openDetail({{ json_encode($m) }})" class="bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold px-3 py-1.5 rounded-lg text-[10px] transition-all whitespace-nowrap">
                                                Detail & Aksi
                                            </button>
                                            @if($m->status === 'pending')
                                                <div class="flex items-center gap-1 mt-1 justify-end">
                                                    <!-- Approve Form -->
                                                    <form action="{{ route('admin.members.approve', $m->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-2 py-1 rounded-lg text-[10px] flex items-center gap-1 transition-all shadow-xs whitespace-nowrap" onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pendaftaran {{ $m->full_name }}?')">
                                                            <i class="fa-solid fa-check text-[9px]"></i> Setuju
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- Reject Form -->
                                                    <form action="{{ route('admin.members.reject', $m->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold px-2 py-1 rounded-lg text-[10px] flex items-center gap-1 transition-all shadow-xs whitespace-nowrap" onclick="return confirm('Apakah Anda yakin ingin MENOLAK pendaftaran {{ $m->full_name }}?')">
                                                            <i class="fa-solid fa-xmark text-[9px]"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-8 text-slate-450 bg-slate-50 border border-dashed border-slate-200 rounded-2xl">Belum ada data member yang sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $members->links() }}
                </div>
            </div>
        </div>

        <!-- Right Side: settings WA Group (1 Col on XL) -->
        <div class="flex flex-col gap-6">
            <!-- WA Group Settings Card -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h3 class="font-heading font-bold text-slate-800 text-base mb-4 pb-2 border-b border-slate-150"><i class="fa-brands fa-whatsapp text-green-600 mr-2"></i> Grup WhatsApp Member</h3>
                
                @if(session('success') && !session('error'))
                    <!-- inline status success -->
                @endif

                <form method="POST" action="{{ route('admin.settings.wa-link') }}" class="flex flex-col gap-4">
                    @csrf
                    <div>
                        <label for="new_link" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tautan WhatsApp Group Terbaru</label>
                        <input type="url" name="new_link" id="new_link" value="{{ old('new_link', $whatsappLink) }}" required placeholder="https://chat.whatsapp.com/xxxxx"
                               class="w-full bg-slate-50 border border-slate-150 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all">
                        @error('new_link')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl text-xs shadow-xs transition-colors">
                        Perbarui Tautan & Hubungkan Member
                    </button>
                </form>
            </div>

            <!-- WA Group Log Settings Card -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between max-h-[350px]">
                <h3 class="font-heading font-bold text-slate-800 text-xs uppercase tracking-wider mb-4 pb-2 border-b border-slate-150"><i class="fa-solid fa-list-ul mr-1.5 text-slate-400"></i> Riwayat Perubahan Link WA</h3>
                
                <div class="overflow-y-auto pr-1 flex-grow flex flex-col gap-3">
                    @forelse($waLogs as $log)
                        <div class="text-[10px] leading-relaxed flex flex-col gap-0.5 bg-slate-50 border border-slate-100 p-3 rounded-xl">
                            <span class="font-bold text-slate-700">Oleh: {{ $log->changer->name ?? 'System' }}</span>
                            <span class="text-slate-400 mt-0.5">Tanggal: {{ $log->created_at->format('d M Y, H:i') }}</span>
                            <div class="mt-1 flex flex-col gap-0.5 font-mono text-[9px] truncate">
                                <span class="text-red-500">Lama: {{ $log->old_link ?? '(Belum Diatur)' }}</span>
                                <span class="text-green-600 font-bold">Baru: {{ $log->new_link }}</span>
                            </div>
                        </div>
                    @empty
                        <span class="text-xs text-slate-400 text-center py-6">Belum ada riwayat perubahan link grup WA.</span>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- MEMBER VERIFICATION POPUP MODAL (AlpineJS) -->
        <div x-show="detailMember !== null" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white rounded-3xl p-8 max-w-2xl w-full shadow-2xl relative max-h-[90vh] overflow-y-auto flex flex-col justify-between" @click.away="detailMember = null">
                <!-- Close Button -->
                <button @click="detailMember = null" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <h3 class="font-heading font-extrabold text-slate-800 text-base mb-6 border-b border-slate-200 pb-3">
                    <i class="fa-solid fa-id-card text-gemar-gold-500 mr-2"></i> Detail Pendaftaran Member
                </h3>

                <!-- Modal Content -->
                <div class="flex flex-col gap-5 text-xs text-slate-700 leading-relaxed" x-if="detailMember">
                    
                    <!-- 2 Column Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 border border-slate-100 rounded-2xl p-4">
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Nama Lengkap</span>
                            <strong class="text-slate-800 text-sm font-bold block" x-text="detailMember?.full_name"></strong>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Email Terdaftar</span>
                            <span class="text-slate-800 block" x-text="detailMember?.user?.email"></span>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Tanggal Lahir / Usia</span>
                            <span class="text-slate-850 block">
                                <span x-text="detailMember?.birth_date ? new Date(detailMember.birth_date).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : ''"></span>
                                <span x-text="detailMember?.birth_date ? ' (' + (detailMember.age || Math.floor((new Date() - new Date(detailMember.birth_date)) / (365.25 * 24 * 60 * 60 * 1000))) + ' Tahun)' : ''"></span>
                            </span>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Jenis Kelamin</span>
                            <span class="text-slate-850 block" x-text="detailMember?.gender"></span>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Provinsi Asal</span>
                            <strong class="text-slate-800 block" x-text="detailMember?.province"></strong>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Domisili Kota</span>
                            <span class="text-slate-800 block" x-text="detailMember?.city_domicile"></span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-[9px] uppercase font-bold text-slate-400 block">Sekolah / Instansi / Kampus</span>
                            <strong class="text-slate-850 block" x-text="detailMember?.institution"></strong>
                        </div>
                    </div>

                    <!-- Proof Verification Link & Preview -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col gap-4">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block -mb-2 tracking-wider">Berkas & Bukti Follow IG</span>
                        
                        <!-- Link URL -->
                        <template x-if="detailMember?.proof_link">
                            <div class="flex items-center justify-between gap-4 bg-slate-50 p-3 rounded-xl border border-slate-100">
                                <span class="font-mono text-[10px] truncate max-w-sm" x-text="detailMember.proof_link"></span>
                                <a :href="detailMember.proof_link" target="_blank" class="bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold px-3 py-1.5 rounded-lg text-[10px] flex-shrink-0 flex items-center gap-1.5 transition-colors">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Tautan
                                </a>
                            </div>
                        </template>

                        <!-- Screenshot Image Preview -->
                        <template x-if="detailMember?.proof_image">
                            <div class="flex flex-col gap-2">
                                <span class="text-[10px] text-slate-400 font-semibold"><i class="fa-regular fa-image mr-1"></i> Tangkapan Layar (Screenshot) Bukti Follow IG:</span>
                                <div class="w-full max-h-60 rounded-xl overflow-hidden border border-slate-200 bg-slate-50 flex items-center justify-center">
                                    <img :src="'/storage/' + detailMember.proof_image" class="max-h-60 object-contain w-full">
                                </div>
                            </div>
                        </template>

                        <template x-if="!detailMember?.proof_link && !detailMember?.proof_image">
                            <span class="text-slate-400">Tidak melampirkan berkas bukti fisik.</span>
                        </template>
                    </div>

                    <!-- Action Notes Input -->
                    <div>
                        <label for="admin_notes" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Catatan Admin / Catatan Penolakan (Opsional)</label>
                        <textarea id="admin_notes" rows="2" x-model="actionNotes" placeholder="Tuliskan catatan alasan jika Anda menolak pendaftaran member ini..."
                                  class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-xs transition-all"></textarea>
                    </div>
                </div>

                <!-- Footer Buttons inside Modal -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex justify-between items-center gap-4 flex-wrap">
                    <button @click="detailMember = null" class="bg-slate-100 text-slate-600 hover:bg-slate-200 font-bold px-5 py-2.5 rounded-xl text-xs transition-colors">Tutup</button>
                    
                    <div class="flex items-center gap-2">
                        <!-- Reject Form -->
                        <form :action="'/admin/members/' + detailMember?.id + '/reject'" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="admin_notes" :value="actionNotes">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-all" onclick="return confirm('Apakah Anda yakin ingin MENOLAK pendaftaran member ini?')">
                                Tolak Member
                            </button>
                        </form>
                        
                        <!-- Approve Form -->
                        <form :action="'/admin/members/' + detailMember?.id + '/approve'" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="admin_notes" :value="actionNotes">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-all" onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pendaftaran member ini?')">
                                Setujui & Beri Akses
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
