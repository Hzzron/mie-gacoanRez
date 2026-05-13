@extends('layouts.app')

@section('content')

<h2 class="fw-bold mb-4">
    Keranjang 🛒
</h2>

@php
$total = 0;
@endphp

@forelse($cart as $id => $item)

@php
$total += $item['harga'] * $item['qty'];
@endphp

<div class="menu-card mb-3">

    <div class="d-flex">

        <img src="{{ asset('images/'.$item['gambar']) }}"
             style="width:120px;height:120px;object-fit:cover;">

        <div class="p-3 w-100">

            <h5 class="fw-bold">
                {{ $item['nama'] }}
            </h5>

            <div class="menu-price">
                Rp {{ number_format($item['harga']) }}
            </div>

            <div class="mb-2">
                Qty : {{ $item['qty'] }}
            </div>

            <a href="/cart/remove/{{ $id }}"
               class="btn btn-danger btn-sm rounded-pill">

               Hapus

            </a>

        </div>

    </div>

</div>

@empty

<div class="alert alert-warning">

    Keranjang kosong

</div>

@endforelse

<div class="card border-0 shadow-lg rounded-4 p-4 mt-4">

    <h4 class="fw-bold">
        Total:
    </h4>

    <h2 class="menu-price">
        Rp {{ number_format($total) }}
    </h2>

    <a href="/checkout"
       class="btn btn-purple w-100 mt-3">

        Checkout

    </a>

</div>

@endsection