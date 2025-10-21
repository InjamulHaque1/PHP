<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <h1>Welcome to My Laravel {{ $title }} Page</h1>

    <!-- Navigation Links -->
    <nav>
        <a href="{{ route('home') }}">Home</a> |
        <a href="{{ route('about') }}">About</a> |
        <a href="{{ route('contact') }}">Contact</a> |
        <a href="{{ route('products.index') }}">Products</a> <!-- CRUD link -->
    </nav>

    <p>This is your home page. You can now manage your products by clicking on "Products".</p>
</body>
</html>
