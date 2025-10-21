<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <h1>Welcome to My Laravel {{ $title }} page</h1>
    <a href="{{ route('home') }}" class="btn">Home</a>
    <a href="{{ route('about') }}" class="btn">About</a>
    <a href="{{ route('contact') }}" class="btn">Contact</a>
</body>
</html>