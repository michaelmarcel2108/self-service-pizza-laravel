<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(to bottom, #d7f2f5, #c8f3df);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: #fff;
            border: 1px solid #cfcfcf;        
            border-radius: 30px;              
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1); 
            padding: 40px;
        }

        h1 {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #000;
        }

        .product-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 8px;
            gap: 16px;
        }

        .product-info {
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 700;
            color: #000;
        }

        .product-category {
            font-size: 0.85rem;
            color: #777;
        }

        .product-price {
            background: #4ed3c6;      
            color: #000;             
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 50px;     
            font-size: 0.95rem;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $title }}</h1>
        <div class="product-list">
            @foreach ($products as $product)
                <div class="product-item">
                    <!-- Gambar produk -->
                    <img class="product-img" src="{{ asset('storage/' . $product->img) }}" alt="{{ $product->name }}">

                    <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-category">{{ $product->category->category }}</div>
                    </div>

                    <div class="product-price">Rp. {{ number_format($product->price, 2, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
