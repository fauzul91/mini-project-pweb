<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body class="p-10">
    {{-- @foreach ($products as $product)
        <h1>{{ $product->name }}</h1>
        <h3>{{ $product->price }}</h3>
        <p>{{ $product->description }}</p>
    @endforeach --}}

    <div class="flex items-center justify-between">
        <h1 class="text-5xl font-bold mb-4">List Product</h1>
        <a href="{{ route('products.create') }}" class="px-6 py-2 bg-black text-white rounded-xl text-center">Tambah Produk</a>
    </div>

    @forelse ($products as $product)
        <div class="px-4 py-2 rounded-md bg-white text-black drop-shadow flex flex-col  mb-4">
            <h1>Product Name: {{ $product->name }}</h1>
            <h3>Product Price: {{ $product->price }}</h3>
            <p>Product Description: {{ $product->description }}</p>
        </div>
    @empty
        <h1>Data kosong woi!</h1>
        @endforelse
        
    <div>
        {{ $products->links() }}
    </div>
</body>
</html>