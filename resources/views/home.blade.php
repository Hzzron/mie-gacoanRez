@extends('layouts.app')

@section('content')

@if(session('success'))

<div class="success-alert">
    {{ session('success') }}
</div>

@endif

<!-- HEADER -->

<div class="header">

    <div>

        <div class="text-muted">
            Welcome 👋
        </div>

        <div class="user-name">
            MAMAT VICE
        </div>

    </div>

    <img src="https://i.pravatar.cc/100"
         class="profile-img">

</div>

<!-- SEARCH -->

<form action="/search">

<div class="search-wrapper">

    <i class="bi bi-search search-icon"></i>

    <input type="text"
           name="search"
           class="search-input"
           placeholder="Cari makanan...">

</div>

</form>

<!-- BANNER -->

<div class="banner">

    <div class="row align-items-center">

        <div class="col-7">

            <div class="banner-title">
                FLASH SALE 🔥
            </div>

            <p>
                Diskon hingga 50%
            </p>

        </div>

        <div class="col-5 text-end">

            <img src="https://cdn-icons-png.flaticon.com/512/5787/5787016.png">

        </div>

    </div>

</div>

<!-- CATEGORY -->

<div class="category-scroll">

@foreach($categories as $category)

<a href="/category/{{ $category->kategori }}"
   class="text-decoration-none text-dark">

    <div class="category-item">

        @if($category->kategori == 'Mie')

        <img src="https://images.unsplash.com/photo-1626804475297-41608ea09aeb">

        @elseif($category->kategori == 'Dimsum')

        <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d">

        @elseif($category->kategori == 'Drink')

        <img src="https://images.unsplash.com/photo-1551024709-8f23befc6cf7">

        @elseif($category->kategori == 'Snack')

        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b">

        @else

        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836">

        @endif

        <p>
            {{ $category->kategori }}
        </p>

    </div>

</a>

@endforeach

</div>

<!-- TITLE -->

<div class="section-title">
    Recommendation
</div>

<!-- MENU -->

<div class="row">

@foreach($menus as $menu)

<div class="col-6">

    <div class="menu-card">

        <!-- FAVORITE -->

        <form action="/favorite/{{ $menu->id }}"
              method="POST">

            @csrf

            <button class="favorite-btn">

                @if($menu->favorite)

                    ❤️

                @else

                    🤍

                @endif

            </button>

        </form>

        <!-- IMAGE -->

        <img src="{{ asset('images/'.$menu->gambar) }}"
             class="menu-img">

        <!-- CONTENT -->

        <div class="menu-content">

            <div class="menu-title">
                {{ $menu->nama }}
            </div>

            <div class="menu-price mb-2">
                Rp {{ number_format($menu->harga) }}
            </div>

            <div class="text-muted small mb-3">
                Stock: {{ $menu->stock ?? 10 }}
            </div>

            <div class="d-flex gap-2">

                <a href="/detail/{{ $menu->id }}"
                   class="btn btn-light w-50 rounded-pill">

                    Detail

                </a>

                <form action="/cart/add/{{ $menu->id }}"
                      method="POST"
                      class="w-50">

                    @csrf

                    <button class="btn btn-purple w-100">

                        Pesan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection