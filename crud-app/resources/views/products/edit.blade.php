<!-- resources/views/products/edit.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            Name: <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </p>
        <p>
            Description: <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </p>
        <p>
            Price: <input type="text" name="price" value="{{ old('price', $product->price) }}">
        </p>
        <p>
            Quantity: <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}">
        </p>
        <p>
            <button type="submit">Update Product</button>
        </p>
    </form>
</body>
</html>
