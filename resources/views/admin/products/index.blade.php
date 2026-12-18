@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Manajemen Produk</h2>
            <p class="text-muted mb-0">
                Kelola data produk dan persediaan stok
            </p>
        </div>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form tambah produk --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Produk Baru</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.products.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    {{-- Nama produk --}}
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">
                            Nama Produk
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama produk"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">
                            Kategori
                        </label>

                        <select name="category"
                                id="category"
                                class="form-select @error('category') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ old('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach

                        </select>

                        @error('category')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">
                            Harga Produk (Rp)
                        </label>

                        <input type="number"
                               name="price"
                               id="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}"
                               placeholder="Contoh: 50000"
                               min="0"
                               step="1"
                               required>

                        @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label">
                            Jumlah Stok
                        </label>

                        <input type="number"
                               name="stock"
                               id="stock"
                               class="form-control @error('stock') is-invalid @enderror"
                               value="{{ old('stock', 0) }}"
                               placeholder="Masukkan jumlah stok"
                               min="0"
                               required>

                        @error('stock')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">
                            Deskripsi Produk
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                {{-- Tombol simpan --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Produk
                </button>

                <button type="reset" class="btn btn-secondary">
                    Reset
                </button>

            </form>
        </div>
    </div>

    {{-- Tabel daftar produk --}}
    <div class="card shadow-sm">
        <div class="card-header bg-blue">
            <h5 class="mb-0 fw-bold">Daftar Produk</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($products as $product)

                            <tr>
                                <td>
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $product->name }}
                                </td>

                                <td>
                                    {{ $product->category }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <x-stock-badge :stock="$product->stock" />
                                </td>

                                <td>
                                    {{ $product->description ?: '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada produk yang tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
