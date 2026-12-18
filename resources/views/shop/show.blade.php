@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="container py-5">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-4">

        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">Beranda</a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ route('shop.index') }}">Produk</a>
            </li>

            <li class="breadcrumb-item active">
                {{ $product->name }}
            </li>

        </ol>

    </nav>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- DETAIL PRODUK --}}
    <div class="row g-5 align-items-start">

        {{-- GAMBAR PRODUK --}}
        <div class="col-lg-6">

            <div class="product-image-wrapper rounded-4 overflow-hidden">

                @if (!empty($product->image))
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="img-fluid w-100"
                        style="max-height: 560px; object-fit: cover;"
                    >
                @else

                    <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded-4"
                         style="min-height: 400px;">

                        <span class="display-1 fw-bold">
                            {{ strtoupper(substr($product->name, 0, 2)) }}
                        </span>

                    </div>

                @endif

            </div>

        </div>


        {{-- INFORMASI PRODUK --}}
        <div class="col-lg-6">

            <span class="badge bg-primary mb-3">
                {{ $product->category }}
            </span>

            <h1 class="fw-bold mb-3">
                {{ $product->name }}
            </h1>

            <h2 class="text-primary fw-bold mb-4">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </h2>


            {{-- DESKRIPSI --}}
            <p class="text-body-secondary mb-4">

                {{ $product->description ?: 'Belum ada deskripsi produk.' }}

            </p>


            {{-- INFORMASI STOK --}}
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">

                @if (isset($product->stock) && $product->stock > 0)

                    @if ($product->stock <= 5)

                        <span class="badge bg-warning text-dark">
                            Menipis ({{ $product->stock }})
                        </span>

                    @else

                        <span class="badge bg-success">
                            Tersedia
                        </span>

                    @endif

                    <span class="text-body-secondary">
                        Stok: {{ $product->stock }}
                    </span>

                @else

                    <span class="badge bg-danger">
                        Stok tidak tersedia
                    </span>

                @endif

                @if (!empty($product->is_featured))
                    <span class="badge bg-primary">
                        <i class="bi bi-star-fill"></i>
                        Unggulan
                    </span>
                @endif

            </div>


            {{-- FORM KERANJANG --}}
            @if (!isset($product->stock) || $product->stock > 0)

                <form action="{{ route('cart.store', $product->id) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label for="quantity" class="form-label fw-semibold">
                            Jumlah Produk
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            class="form-control"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            max="{{ isset($product->stock) ? min(99, $product->stock) : 99 }}"
                            required
                        >

                        @error('quantity')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <button type="submit"
                            class="btn btn-primary btn-lg">

                        <i class="bi bi-cart-plus me-2"></i>

                        Tambahkan ke Keranjang

                    </button>

                </form>

            @else

                <button type="button"
                        class="btn btn-secondary btn-lg"
                        disabled>

                    <i class="bi bi-cart-x me-2"></i>
                    Stok Habis

                </button>

            @endif


            <div class="mt-3">

                <a href="{{ route('cart.index') }}"
                   class="btn btn-outline-primary">

                    <i class="bi bi-cart3 me-2"></i>
                    Lihat Keranjang

                </a>

            </div>

            <p class="small text-body-secondary mt-3">

                <i class="bi bi-shield-check me-1"></i>
                Periksa kembali produk sebelum melanjutkan pembelian.

            </p>

        </div>

    </div>


    {{-- PRODUK TERKAIT --}}
    @if (isset($related) && $related->isNotEmpty())

        <section class="mt-5 pt-4">

            <h3 class="fw-bold mb-4">
                Produk Terkait
            </h3>

            <div class="row g-4">

                @foreach ($related as $item)

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="card h-100 border-0 shadow-sm">

                            <a href="{{ route('shop.show', $item->slug) }}"
                               class="text-decoration-none">

                                @if (!empty($item->image))

                                    <img
                                        src="{{ asset('storage/' . $item->image) }}"
                                        alt="{{ $item->name }}"
                                        class="card-img-top"
                                        style="height: 180px; object-fit: cover;"
                                    >

                                @else

                                    <div class="bg-primary text-white d-flex align-items-center justify-content-center"
                                         style="height: 180px;">

                                        <span class="fs-2 fw-bold">
                                            {{ strtoupper(substr($item->name, 0, 2)) }}
                                        </span>

                                    </div>

                                @endif

                            </a>

                            <div class="card-body">

                                <span class="badge bg-primary">
                                    {{ $item->category }}
                                </span>

                                <h6 class="fw-bold mt-2">

                                    <a href="{{ route('shop.show', $item->slug) }}"
                                       class="text-decoration-none text-body">

                                        {{ $item->name }}

                                    </a>

                                </h6>

                                <strong class="text-primary">

                                    Rp {{ number_format($item->price, 0, ',', '.') }}

                                </strong>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    @endif

</div>

@endsection
