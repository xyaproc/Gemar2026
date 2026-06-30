@extends('layouts.public')

@section('title', 'Pendaftaran Member GEMAR')

@section('content')
    <!-- Header -->
    <section class="bg-gemar-navy-950 text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Membership Portal</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Registrasi Member Yayasan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Lengkapi profil kepesertaan Anda untuk mengakses modul Ruang Belajar, mengikuti Batch Learning, serta mendapatkan sertifikat resmi.
            </p>
        </div>
    </section>

    <!-- Form Section -->
    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if($member && $member->status === 'rejected')
                <!-- Rejection Notice -->
                <div class="bg-red-50 border border-red-200 rounded-2xl p-5 mb-8 flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-exclamation text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-red-800 text-sm mb-1">Pendaftaran Sebelumnya Ditolak</h4>
                        <p class="text-xs text-red-700 leading-relaxed">{{ $member->admin_notes ?? 'Silakan lengkapi kembali berkas persyaratan Anda dengan benar.' }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 shadow-sm">
                <h3 class="font-heading font-bold text-gemar-navy-950 text-xl mb-6 pb-3 border-b border-slate-200">
                    <i class="fa-solid fa-user-pen text-gemar-gold-500 mr-2"></i> 
                    {{ $member ? 'Perbarui Berkas Pendaftaran' : 'Formulir Data Pribadi Member' }}
                </h3>

                <form action="{{ route('member.register.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="full_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="full_name" id="full_name" required value="{{ old('full_name', $member->full_name ?? auth()->user()->name) }}"
                               class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        @error('full_name')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nomor WhatsApp / HP -->
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" id="phone" required value="{{ old('phone', $member->phone ?? '') }}" placeholder="Contoh: 081234567890"
                               class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        @error('phone')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <!-- Tanggal Lahir -->
                        <div>
                            <label for="birth_date" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Lahir</label>
                            <input type="date" name="birth_date" id="birth_date" required value="{{ old('birth_date', $member ? $member->birth_date->format('Y-m-d') : '') }}"
                                   class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                            @error('birth_date')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Usia -->
                        <div>
                            <label for="age" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Usia (Tahun)</label>
                            <input type="number" name="age" id="age" required min="1" max="120" value="{{ old('age', $member->age ?? '') }}" placeholder="Contoh: 22"
                                   class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                            @error('age')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div>
                            <label for="gender" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jenis Kelamin</label>
                            <select name="gender" id="gender" required
                                    class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('gender', $member->gender ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('gender', $member->gender ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Instansi/Sekolah -->
                    <div>
                        <label for="institution" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Instansi / Sekolah / Universitas</label>
                        <input type="text" name="institution" id="institution" required value="{{ old('institution', $member->institution ?? '') }}" placeholder="Contoh: Universitas Indonesia / SMAN 1 Jakarta"
                               class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                        @error('institution')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Asal Provinsi -->
                        <div>
                            <label for="province" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Asal Provinsi</label>
                            <select name="province" id="province" required
                                    class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                                <option value="" disabled selected>Pilih Provinsi</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov }}" {{ old('province', $member->province ?? '') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                                @endforeach
                            </select>
                            @error('province')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Domisili Kota/Kabupaten -->
                        <div>
                            <label for="city_domicile" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kota / Kabupaten Domisili</label>
                            <input type="text" name="city_domicile" id="city_domicile" required value="{{ old('city_domicile', $member->city_domicile ?? '') }}" placeholder="Contoh: Jakarta Selatan / Sleman"
                                   class="w-full bg-white border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2.5 text-sm transition-all">
                            @error('city_domicile')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Bukti Persyaratan (Link / Image) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 mt-2 flex flex-col gap-4">
                        <div>
                            <h4 class="font-heading font-bold text-slate-800 text-xs sm:text-sm mb-1 uppercase tracking-wider">Bukti Follow Instagram & Berkas Persyaratan</h4>
                            <p class="text-[10px] text-slate-400 font-medium">Anda wajib melampirkan minimal salah satu: berupa link tautan postingan / Google Drive, ATAU mengunggah gambar tangkapan layar (screenshot).</p>
                        </div>
                        
                        <!-- Bukti Tautan Link -->
                        <div>
                            <label for="proof_link" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Tautan Bukti (URL)</label>
                            <input type="url" name="proof_link" id="proof_link" value="{{ old('proof_link', $member->proof_link ?? '') }}" placeholder="Contoh: https://instagram.com/p/xxxxxx atau https://drive.google.com/xxxxxx"
                                   class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-2 text-xs transition-all">
                            @error('proof_link')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="h-px bg-slate-100 flex-grow"></div>
                            <span class="text-[10px] uppercase font-bold text-slate-300">Atau</span>
                            <div class="h-px bg-slate-100 flex-grow"></div>
                        </div>

                        <!-- Bukti Upload Gambar -->
                        <div>
                            <label for="proof_image" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Unggah Gambar Bukti (Screenshot)</label>
                            <input type="file" name="proof_image" id="proof_image" accept="image/*"
                                   class="w-full bg-slate-50 border border-slate-200 focus:border-gemar-gold-500 focus:ring-1 focus:ring-gemar-gold-500 rounded-xl px-4 py-1.5 text-xs transition-all">
                            <span class="text-[9px] text-slate-400 mt-1 block">Format: JPG, JPEG, PNG, GIF. Ukuran maksimal: 5 MB.</span>
                            
                            @if($member && $member->proof_image)
                                <div class="mt-3 flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center">
                                        <img src="{{ asset('storage/' . $member->proof_image) }}" class="object-cover w-full h-full">
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-semibold"><i class="fa-solid fa-circle-check text-green-500 mr-1"></i> Gambar bukti sebelumnya sudah diunggah</span>
                                </div>
                            @endif
                            @error('proof_image')
                                <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Instagram Checkbox -->
                    <div class="mt-2">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="instagram_confirm" id="instagram_confirm" value="1" required
                                   class="rounded-sm border-slate-350 text-gemar-gold-500 focus:ring-gemar-gold-500 mt-1">
                            <span class="text-xs text-slate-600 leading-relaxed select-none">
                                Saya menyatakan telah mem-follow akun Instagram resmi 
                                <a href="https://instagram.com/gemar_indonesia" target="_blank" class="text-gemar-gold-600 hover:underline font-bold"><i class="fa-brands fa-instagram text-sm"></i> @gemar_indonesia</a> 
                                secara sukarela dan bersedia mengikuti seluruh peraturan Yayasan Gemar.
                            </span>
                        </label>
                        @error('instagram_confirm')
                            <span class="text-xs text-red-500 mt-1 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-gemar-gold-500 hover:bg-gemar-gold-600 text-gemar-navy-950 font-bold py-3.5 rounded-xl text-sm transition-all shadow-md shadow-gemar-gold-500/10 mt-4">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Formulir Pendaftaran
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
