<!-- resources/views/products/show.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>View Product</title>
</head>
<body>
    <h1>Product Details</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    <p><strong>ID:</strong> {{ $product->id }}</p>
    <p><strong>Name:</strong> {{ $product->name }}</p>
    <p><strong>Description:</strong> {{ $product->description }}</p>
    <p><strong>Price:</strong> {{ $product->price }}</p>
    <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
</body>
</html>
