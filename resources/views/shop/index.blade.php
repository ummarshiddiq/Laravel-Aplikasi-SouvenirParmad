@extends('layouts.app')

@section('title', 'Produk')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">

        <span class="text-primary fw-semibold">
            Katalog Merch Kampus
        </span>

        <h1 class="fw-bold mt-2">
            Semua Produk
        </h1>

        <p class="text-body-secondary">
            Temukan berbagai produk merchandise kampus.
        </p>

    </div>


    {{-- KATEGORI --}}
    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('shop.index') }}"
           class="btn {{ empty($activeCategory) ? 'btn-primary' : 'btn-outline-primary' }}">

            <i class="bi bi-grid me-1"></i>
            Semua

        </a>


        @foreach (\App\Models\Product::CATEGORIES as $name => $icon)

            <a href="{{ route('shop.index', ['category' => $name]) }}"
               class="btn {{ ($activeCategory ?? '') === $name ? 'btn-primary' : 'btn-outline-primary' }}">

                <i class="bi {{ $icon }} me-1"></i>
                {{ $name }}

            </a>

        @endforeach

    </div>


    {{-- DAFTAR PRODUK --}}
    <div class="row g-4">

        @forelse ($products as $product)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    {{-- GAMBAR --}}
                    <a href="{{ route('shop.show', $product->slug) }}"
                       class="text-decoration-none">

                        @if (!empty($product->image))

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="card-img-top"
                                style="height: 200px; object-fit: cover;"
                            >

                        @else

                            <div class="bg-primary text-white d-flex align-items-center justify-content-center"
                                 style="height: 200px;">

                                <span class="display-5 fw-bold">
                                    {{ strtoupper(substr($product->name, 0, 2)) }}
                                </span>

                            </div>

                        @endif

                    </a>


                    {{-- INFORMASI --}}
                    <div class="card-body d-flex flex-column">

                        <div class="mb-2">

                            <span class="badge bg-primary">
                                {{ $product->category }}
                            </span>

                        </div>


                        <h6 class="fw-bold">

                            <a href="{{ route('shop.show', $product->slug) }}"
                               class="text-decoration-none text-body">

                                {{ $product->name }}

                            </a>

                        </h6>


                        <strong class="text-primary mb-3">

                            Rp {{ number_format($product->price, 0, ',', '.') }}

                        </strong>


                        <div class="mt-auto">

                            @if (isset($product->stock) && $product->stock < 1)

                                <span class="badge bg-danger">
                                    Habis
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Tersedia
                                </span>

                            @endif

                            <a href="{{ route('shop.show', $product->slug) }}"
                               class="btn btn-outline-primary btn-sm w-100 mt-3">

                                <i class="bi bi-eye me-1"></i>
                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="text-center py-5">

                    <i class="bi bi-inbox display-3 text-body-secondary"></i>

                    <h5 class="mt-3">
                        Produk Belum Tersedia
                    </h5>

                    <p class="text-body-secondary">
                        Belum ada produk pada kategori ini.
                    </p>

                    <a href="{{ route('shop.index') }}"
                       class="btn btn-primary">

                        Lihat Semua Produk

                    </a>

                </div>

            </div>

        @endforelse

    </div>


    {{-- PAGINATION --}}
    @if ($products->hasPages())

        <div class="d-flex justify-content-center mt-5">

            {{ $products->withQueryString()->links() }}

        </div>

    @endif

</div>

@endsection
