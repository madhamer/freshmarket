
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk Pertanian</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f7f2;
            color: #26352a;
        }

        header {
            background: #246b45;
            color: white;
            padding: 22px 8%;
        }

        header h1 {
            margin: 0;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px #00000012;
        }

        .card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .content {
            padding: 16px;
        }

        .price {
            color: #246b45;
            font-weight: bold;
        }

        .detail {
            display: inline-block;
            background: #246b45;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 10px;
        }

        .empty {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Pasar Hasil Pertanian</h1>
    <p>Temukan produk pertanian segar langsung dari petani.</p>
</header>

<div class="container">

    <h2>Katalog Produk</h2>

    <a href="{{ route('products.create') }}" class="detail">
        + Tambah Product
    </a>

    <div class="products">

        @forelse ($products as $product)

            <div class="card">

                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @else
                    <img src="https://placehold.co/400x250?text=Produk"
                         alt="Tidak ada foto">
                @endif

                <div class="content">

                    <h3>{{ $product->name }}</h3>

                    <p>{{ $product->category }}</p>

                    <p class="price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                        / {{ $product->unit }}
                    </p>

                    <p>Stok: {{ $product->stock }}</p>

                    <p>
                        Petani:
                        {{ $product->farmer->shop_name ?? 'Petani' }}
                    </p>

                    <a href="{{ route('catalog.show', $product->id) }}"
                       class="detail">
                        Lihat Detail
                    </a>

                </div>
            </div>

        @empty

            <div class="empty">
                <h3>Belum Ada Produk</h3>
                <p>Produk yang ditambahkan petani akan muncul di sini.</p>
            </div>

        @endforelse

    </div>

    <div style="margin-top: 25px;">
        {{ $products->links() }}
    </div>

</div>

</body>
</html>
