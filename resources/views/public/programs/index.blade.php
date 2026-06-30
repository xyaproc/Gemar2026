@extends('layouts.public')

@section('title', 'Program Unggulan')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Inisiatif Sosial</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Program Unggulan Kami</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Membangun potensi pemuda melalui berbagai bidang garapan pendidikan, literasi kepenulisan, kepemimpinan, dan bakti sosial.
            </p>
        </div>
    </section>

    <!-- Program Catalog -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($programs as $program)
                    <div class="group bg-slate-50 rounded-3xl border border-slate-100 hover:border-gemar-gold-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col h-full">
                        <div class="relative h-48 overflow-hidden bg-gemar-navy-950">
                            @if($program->photo)
                                <img src="{{ $program->photo }}" alt="{{ $program->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white">
                                    <i class="fa-solid fa-layer-group text-4xl text-gemar-gold-500/50"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-gemar-navy-950/80 text-gemar-gold-500 text-xs font-bold px-3 py-1 rounded-full border border-gemar-navy-800">
                                {{ strtoupper($program->status) }}
                            </div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow gap-4 justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-xl text-gemar-navy-950 group-hover:text-gemar-gold-600 transition-colors">
                                    {{ $program->name }}
                                </h3>
                                <p class="text-slate-500 text-sm leading-relaxed mt-2">
                                    {{ Str::limit($program->description, 140) }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-200 flex justify-between items-center mt-6">
                                <span class="text-xs text-slate-400 font-bold uppercase"><i class="fa-solid fa-bullseye text-gemar-gold-500 mr-1.5"></i> Target: {{ $program->target }} Pemuda</span>
                                <a href="/programs/{{ $program->slug }}" class="inline-flex items-center text-sm font-bold text-gemar-navy-900 hover:text-gemar-gold-600 transition-colors">
                                    Detail <i class="fa-solid fa-arrow-right text-xs ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16">
                        <i class="fa-solid fa-boxes-packing text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500">Belum ada program aktif saat ini.</span>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Links -->
            <div class="mt-16">
                {{ $programs->links() }}
            </div>
        </div>
    </section>
@endsection
