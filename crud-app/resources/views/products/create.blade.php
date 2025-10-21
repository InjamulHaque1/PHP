<!-- resources/views/products/create.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <p>
            Name: <input type="text" name="name" value="{{ old('name') }}">
        </p>
        <p>
            Description: <textarea name="description">{{ old('description') }}</textarea>
        </p>
        <p>
            Price: <input type="text" name="price" value="{{ old('price') }}">
        </p>
        <p>
            Quantity: <input type="number" name="quantity" value="{{ old('quantity') }}">
        </p>
        <p>
            <button type="submit">Add Product</button>
        </p>
    </form>
</body>
</html>
