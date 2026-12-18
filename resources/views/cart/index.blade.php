@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <span class="text-primary fw-semibold">
            SouvenirParmad
        </span>

        <h1 class="fw-bold mt-2">
            <i class="bi bi-cart3 me-2"></i>
            Keranjang Belanja
        </h1>

        <p class="text-body-secondary">
            Periksa kembali produk pilihanmu sebelum melanjutkan.
        </p>
    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif


    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- JIKA KERANJANG TIDAK KOSONG --}}
    @if (count($cart) > 0)

        <div class="row g-4">

            {{-- DAFTAR PRODUK --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-body py-3">

                        <h5 class="fw-bold mb-0">
                            Daftar Produk
                        </h5>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="p-3">Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($cart as $item)

                                        <tr>

                                            {{-- NAMA PRODUK --}}
                                            <td class="p-3">

                                                <div class="fw-semibold">
                                                    {{ $item['name'] }}
                                                </div>

                                                <small class="text-body-secondary">
                                                    {{ $item['slug'] ?? '' }}
                                                </small>

                                            </td>


                                            {{-- HARGA --}}
                                            <td class="text-nowrap">

                                                Rp {{ number_format($item['price'], 0, ',', '.') }}

                                            </td>


                                            {{-- JUMLAH --}}
                                            <td>

                                                <form
                                                    action="{{ route('cart.update', $item['id']) }}"
                                                    method="POST"
                                                >

                                                    @csrf
                                                    @method('PUT')

                                                    <input
                                                        type="number"
                                                        name="quantity"
                                                        value="{{ $item['quantity'] }}"
                                                        min="1"
                                                        max="99"
                                                        class="form-control"
                                                        style="width: 85px;"
                                                        aria-label="Jumlah produk"
                                                        onchange="this.form.submit()"
                                                        required
                                                    >

                                                </form>

                                            </td>


                                            {{-- SUBTOTAL --}}
                                            <td class="fw-semibold text-nowrap">

                                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}

                                            </td>


                                            {{-- HAPUS --}}
                                            <td>

                                                <form
                                                    action="{{ route('cart.destroy', $item['id']) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        aria-label="Hapus produk"
                                                    >

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                {{-- TOMBOL NAVIGASI --}}
                <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">

                    <a href="{{ route('shop.index') }}"
                       class="btn btn-outline-primary">

                        <i class="bi bi-arrow-left me-2"></i>
                        Lanjut Belanja

                    </a>


                    <form action="{{ route('cart.clear') }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin mengosongkan keranjang?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger">

                            <i class="bi bi-trash me-2"></i>
                            Kosongkan Keranjang

                        </button>

                    </form>

                </div>

            </div>


            {{-- RINGKASAN BELANJA --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            Ringkasan Belanja
                        </h5>


                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-body-secondary">
                                Jenis Produk
                            </span>

                            <strong>
                                {{ count($cart) }}
                            </strong>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-body-secondary">
                                Total Item
                            </span>

                            <strong>
                                {{ collect($cart)->sum('quantity') }}
                            </strong>

                        </div>


                        <hr>


                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <span class="fw-semibold">
                                Total Harga
                            </span>

                            <strong class="text-primary fs-5">

                                Rp {{ number_format($total, 0, ',', '.') }}

                            </strong>

                        </div>


                        <button type="button"
                                class="btn btn-primary w-100"
                                disabled>

                            <i class="bi bi-credit-card me-2"></i>
                            Checkout Segera Hadir

                        </button>


                        <p class="text-body-secondary text-center small mt-3 mb-0">

                            Fitur pembayaran belum tersedia.

                        </p>

                    </div>

                </div>

            </div>

        </div>


    @else

        {{-- KERANJANG KOSONG --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <i class="bi bi-cart-x display-1 text-body-secondary"></i>

                <h4 class="fw-bold mt-3">
                    Keranjang Masih Kosong
                </h4>

                <p class="text-body-secondary">
                    Kamu belum menambahkan produk ke keranjang belanja.
                </p>

                <a href="{{ route('shop.index') }}"
                   class="btn btn-primary mt-2">

                    <i class="bi bi-bag me-2"></i>
                    Mulai Belanja

                </a>

            </div>

        </div>

    @endif

</div>

@endsection
