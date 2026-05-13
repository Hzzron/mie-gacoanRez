@extends('layouts.app')

@section('content')

<h2 class="fw-bold mb-4">
    Checkout 💳
</h2>

<form action="/checkout/process"
      method="POST">

@csrf

<div class="mb-3">

    <label class="fw-bold mb-2">
        Nama Lengkap
    </label>

    <input type="text"
           name="nama"
           class="form-control rounded-4 p-3"
           required>

</div>

<div class="mb-3">

    <label class="fw-bold mb-2">
        Nomor HP
    </label>

    <input type="text"
           name="hp"
           class="form-control rounded-4 p-3"
           required>

</div>

<div class="mb-3">

    <label class="fw-bold mb-2">
        Alamat
    </label>

    <textarea name="alamat"
              rows="5"
              class="form-control rounded-4 p-3"
              required></textarea>

</div>

<div class="mb-4">

    <label class="fw-bold mb-2">
        Metode Pembayaran
    </label>

    <select name="pembayaran"
            class="form-select rounded-4 p-3">

        <option>COD</option>

        <option>DANA</option>

        <option>OVO</option>

        <option>GoPay</option>

    </select>

</div>

<button class="btn btn-purple w-100">

    Bayar Sekarang

</button>

</form>

@endsection