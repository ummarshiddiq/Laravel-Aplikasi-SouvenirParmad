@props([
    'stock' => 0,
])

@php
    $stock = (int) $stock;
@endphp

@if ($stock <= 0)

    <span class="badge bg-danger">
        <i class="bi bi-x-circle-fill me-1"></i>
        Stok Habis
    </span>

@elseif ($stock <= 10)

    <span class="badge bg-warning text-dark">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Stok Menipis ({{ $stock }})
    </span>

@else

    <span class="badge bg-success">
        <i class="bi bi-check-circle-fill me-1"></i>
        Stok Tersedia ({{ $stock }})
    </span>

@endif
