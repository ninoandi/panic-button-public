<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Life Media')
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
        rel="stylesheet">

    <style>

        body {
            font-family: 'Inter', sans-serif;
        }

        .panic-gradient {
            background: linear-gradient(
                135deg,
                #FF8A5B,
                #E75C7B
            );
        }

        .panic-shadow {
            box-shadow:
                0 20px 60px
                rgba(231,92,123,.35);
        }

    </style>

</head>


<body class="bg-[#F5F7FA]">


@yield('content')


</body>

</html>