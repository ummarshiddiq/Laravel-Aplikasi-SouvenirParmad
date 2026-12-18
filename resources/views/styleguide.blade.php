@extends('layouts.app')

@section('title', 'Panduan Desain')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-5">
        <span class="text-primary fw-semibold">
            Design System
        </span>

        <h1 class="fw-bold mt-2">
            Panduan Desain
        </h1>

        <p class="text-body-secondary">
            Panduan komponen antarmuka Merch Kampus.
        </p>
    </div>


    {{-- WARNA --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">Warna</h4>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <div class="rounded p-4 bg-primary text-white">
                    Primary
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="rounded p-4 bg-info text-white">
                    Info
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="rounded p-4 bg-success text-white">
                    Success
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="rounded p-4 bg-secondary text-white">
                    Secondary
                </div>
            </div>

        </div>

    </section>


    {{-- TOMBOL --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">Tombol</h4>

        <div class="d-flex flex-wrap gap-2">

            <button type="button" class="btn btn-primary">
                Primary
            </button>

            <button type="button" class="btn btn-outline-primary">
                Outline
            </button>

            <button type="button" class="btn btn-success">
                Success
            </button>

            <button type="button" class="btn btn-secondary">
                Secondary
            </button>

        </div>

    </section>


    {{-- KARTU PRODUK --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">Kartu Produk</h4>

        <div class="row g-4">

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    <div class="bg-primary"
                         style="height: 120px;">
                    </div>

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Pakaian
                        </span>

                        <h6 class="fw-semibold mt-2">
                            Jaket Almamater
                        </h6>

                        <div class="d-flex justify-content-between align-items-center">

                            <strong class="text-primary">
                                Rp 385.000
                            </strong>

                            <span class="badge bg-success">
                                Tersedia
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-6 col-md-4 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    <div class="bg-info"
                         style="height: 120px;">
                    </div>

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Pakaian
                        </span>

                        <h6 class="fw-semibold mt-2">
                            Kaos Kampus Navy
                        </h6>

                        <div class="d-flex justify-content-between align-items-center">

                            <strong class="text-primary">
                                Rp 95.000
                            </strong>

                            <span class="badge bg-success">
                                Tersedia
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- FORM --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">Form</h4>

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="row g-3">

                    {{-- Nama Produk --}}
                    <div class="col-md-6">

                        <label for="productName"
                               class="form-label">
                            Nama Produk
                        </label>

                        <input type="text"
                               id="productName"
                               class="form-control"
                               placeholder="Masukkan nama produk">

                    </div>


                    {{-- Kategori --}}
                    <div class="col-md-6">

                        <label for="productCategory"
                               class="form-label">
                            Kategori
                        </label>

                        <select id="productCategory"
                                class="form-select">

                            <option value="" selected disabled>
                                Pilih kategori
                            </option>

                            <option value="Pakaian">
                                Pakaian
                            </option>

                            <option value="Aksesoris">
                                Aksesoris
                            </option>

                            <option value="Alat Tulis">
                                Alat Tulis
                            </option>

                            <option value="Souvenir">
                                Souvenir
                            </option>

                        </select>

                    </div>


                    {{-- Harga --}}
                    <div class="col-md-6">

                        <label for="productPrice"
                               class="form-label">
                            Harga
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input type="number"
                                   id="productPrice"
                                   class="form-control"
                                   placeholder="Masukkan harga"
                                   min="0">

                        </div>

                    </div>


                    {{-- Stok --}}
                    <div class="col-md-6">

                        <label for="productStock"
                               class="form-label">
                            Stok Produk
                        </label>

                        <input type="number"
                               id="productStock"
                               class="form-control"
                               placeholder="Masukkan jumlah stok"
                               min="0">

                    </div>


                    {{-- Deskripsi --}}
                    <div class="col-12">

                        <label for="productDescription"
                               class="form-label">
                            Deskripsi Produk
                        </label>

                        <textarea id="productDescription"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan deskripsi produk"></textarea>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- INFORMASI --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">
            Informasi
        </h4>

        <div class="alert alert-info" role="alert">

            <i class="bi bi-info-circle me-2"></i>

            Silakan lengkapi informasi produk dengan benar.

        </div>

        <div class="alert alert-success" role="alert">

            <i class="bi bi-check-circle me-2"></i>

            Semua komponen desain berhasil ditampilkan.

        </div>

    </section>


    {{-- BADGE STATUS --}}
    <section class="mb-5">

        <h4 class="fw-bold mb-3">
            Badge Status
        </h4>

        <div class="d-flex flex-wrap gap-2">

            <span class="badge bg-success">
                Tersedia
            </span>

            <span class="badge bg-secondary">
                Habis
            </span>

            <span class="badge bg-warning text-dark">
                Menipis
            </span>

            <span class="badge bg-primary">
                Produk Baru
            </span>

        </div>

    </section>

</div>

@endsection
