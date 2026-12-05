<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body {
            font-family: 'Inter', sans-serif;
        }

        .life-gradient {
            background: linear-gradient(
                135deg,
                #FF8A5B,
                #E75C7B
            );
        }

        .sidebar-gradient {
            background:
                linear-gradient(
                    180deg,
                    #172033 0%,
                    #111827 100%
                );
        }

        .scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .scrollbar::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 10px;
        }

    </style>

    @stack('styles')

</head>


<body class="bg-[#F5F7FA] text-[#2F2F2F]">

<div class="flex min-h-screen">


    {{-- SIDEBAR --}}
    @include('components.admin-sidebar')


    <div class="flex-1 min-w-0">


        {{-- NAVBAR --}}
        @include('components.admin-navbar')


        {{-- CONTENT --}}
        <main class="p-6 lg:p-8">

            @yield('content')

        </main>

    </div>

</div>


@stack('scripts')

</body>

</html>