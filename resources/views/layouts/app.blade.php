<!DOCTYPE html>
<html>
<head>

    <title>Mie Gacoan</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body>

<div class="mobile-container">

    @yield('content')

</div>

<div class="bottom-navbar">

    <a href="/">
        <i class="bi bi-house-fill"></i>
    </a>

    <a href="/cart">
        <i class="bi bi-cart-fill"></i>
    </a>

    <a href="/create">
        <i class="bi bi-plus-circle-fill"></i>
    </a>

</div>

</body>
</html>