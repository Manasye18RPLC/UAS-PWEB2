<!DOCTYPE html>
<html>
<head>
    <title>ThriftStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">ThriftStore</a>

        <div class="navbar-nav">
            <a class="nav-link" href="/categories">Kategori</a>
            <a class="nav-link" href="/products">Produk</a>
            <a class="nav-link" href="/transactions">Transaksi</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
