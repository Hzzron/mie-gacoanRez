@extends('layouts.app')

@section('content')

<div class="container py-5">

<div class="card border-0 shadow-lg rounded-4 p-4">

    <h2 class="mb-4">
        Tambah Menu
    </h2>

<form action="/store"
      method="POST"
      enctype="multipart/form-data">

@csrf

<input type="text"
       name="nama"
       class="form-control mb-3"
       placeholder="Nama Menu">

<input type="number"
       name="harga"
       class="form-control mb-3"
       placeholder="Harga">

<select name="kategori"
        class="form-select mb-3">

    <option value="">
        -- Pilih Kategori --
    </option>

    <option value="Mie">
        Mie
    </option>

    <option value="Dimsum">
        Dimsum
    </option>

    <option value="Drink">
        Drink
    </option>

    <option value="Snack">
        Snack
    </option>

</select>
<textarea name="deskripsi"
          class="form-control mb-3"
          rows="5"
          placeholder="Deskripsi"></textarea>

<input type="file"
       name="gambar"
       class="form-control mb-4">

<button class="btn btn-purple w-100 rounded-pill">
    Simpan Menu
</button>

</form>

</div>

</div>

@endsection