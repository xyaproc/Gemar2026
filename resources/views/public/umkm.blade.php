@extends('layouts.public')

@section('title', 'Pasar Rakyat UMKM')

@section('content')
    <!-- Banner Header -->
    <section class="bg-gemar-navy-950 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-gemar-navy-950 via-gemar-navy-900 to-transparent opacity-90 z-10"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col gap-4">
            <span class="text-gemar-gold-500 font-heading font-extrabold uppercase tracking-widest text-xs sm:text-sm">Pasar Rakyat</span>
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white">Produk UMKM Binaan GEMAR</h1>
            <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base font-light">
                Dukung kemandirian ekonomi masyarakat dengan membeli produk-produk kreatif hasil karya pelaku UMKM binaan Yayasan GEMAR.
            </p>
        </div>
    </section>

    <!-- Catalog Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $product)
                    <div class="group bg-slate-50 border border-slate-100 hover:border-gemar-gold-200 rounded-3xl overflow-hidden flex flex-col justify-between h-full shadow-sm hover:shadow-md transition-all duration-300">
                        <div>
                            <!-- Product Image -->
                            <div class="h-56 w-full overflow-hidden bg-gemar-navy-950">
                                @if($product->photo)
                                    <img src="{{ $product->photo }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-white">
                                        <i class="fa-solid fa-basket-shopping text-4xl text-gemar-gold-500/50"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col gap-2">
                                <h3 class="font-heading font-bold text-base text-gemar-navy-950 leading-snug group-hover:text-gemar-gold-600 transition-colors">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                    {{ $product->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 border-t border-slate-200/60 flex flex-col gap-4">
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Harga Produk</span>
                                <span class="text-lg font-extrabold text-gemar-navy-950">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <!-- WhatsApp CTA Link -->
                            <a href="{{ $product->whatsapp_link }}" target="_blank" 
                               class="text-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-2xl text-xs transition-all shadow-md shadow-green-500/10 flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-lg"></i> Hubungi via WhatsApp
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-16 bg-slate-50 border border-slate-100 rounded-3xl">
                        <i class="fa-solid fa-store-slash text-4xl text-slate-300 mb-3 block"></i>
                        <span class="text-slate-500">Belum ada produk UMKM yang terdaftar saat ini.</span>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-16">
                {{ $products->links() }}
            </div>
        </div>
    </section>
@endsection
