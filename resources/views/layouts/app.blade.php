<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Life Media Panic Button')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <header>
        <h2>
            Life Media Panic Button
        </h2>

        @auth
            <p>
                Login sebagai:
                <strong>{{ auth()->user()->name }}</strong>

                |
                
                Role:
                <strong>{{ auth()->user()->role }}</strong>
            </p>
        @endauth
    </header>

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>

    @auth
        <footer>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit">
                    Logout
                </button>
            </form>

        </footer>
    @endauth

</body>

</html>