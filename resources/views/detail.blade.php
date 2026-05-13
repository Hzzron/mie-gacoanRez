@extends('layouts.app')

@section('content')

<img src="{{ asset('images/'.$menu->gambar) }}"
     class="detail-image">

<div class="detail-title">
    {{ $menu->nama }}
</div>

<div class="detail-price mb-3">
    Rp {{ number_format($menu->harga) }}
</div>

<p class="text-muted">
    {{ $menu->deskripsi }}
</p>

<div class="mb-3">

    <span class="badge bg-success">
        Ready Stock {{ $menu->stock ?? 10 }}
    </span>

</div>

<form action="/cart/add/{{ $menu->id }}"
      method="POST">

    @csrf

    <button class="btn btn-purple w-100">

        Pesan Sekarang

    </button>

</form>

@endsection