<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Life Media Panic Button</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <h1>Life Media Panic Button</h1>

    <p>Landing Page</p>

    @if (Route::has('login'))
        <a href="{{ route('login') }}">
            Login
        </a>
    @endif

    @if (Route::has('register'))
        <a href="{{ route('register') }}">
            Register
        </a>
    @endif
</body>
</html>