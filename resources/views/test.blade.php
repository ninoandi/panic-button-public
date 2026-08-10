<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Life Media - IoT Test</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .panic-gradient {
            background: linear-gradient(135deg, #FF8A5B, #E75C7B);
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255,138,91,.6);
            }
            70% {
                box-shadow: 0 0 0 30px rgba(255,138,91,0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255,138,91,0);
            }
        }
    </style>
</head>

<body class="bg-[#F5F7FA] min-h-screen">

<!-- Navbar -->
<nav class="h-16 bg-white border-b flex items-center justify-between px-8">

    <div class="flex items-center gap-3">

        <div class="w-9 h-9 rounded-full panic-gradient"></div>

        <div>
            <div class="font-bold text-xl text-[#2F2F2F]">
                Life Media
            </div>

            <div class="text-xs text-gray-500">
                Panic Button Portal
            </div>
        </div>

    </div>

    <div class="flex items-center gap-4">

        <span class="material-symbols-outlined text-gray-600">
            notifications
        </span>

        <div class="w-9 h-9 rounded-full bg-gray-200"></div>

    </div>

</nav>


<!-- Content -->
<main class="max-w-5xl mx-auto px-6 py-12">

    <div class="text-center">

        <h1 class="text-3xl font-bold text-[#2F2F2F]">
            IoT Panic Button Test
        </h1>

        <p class="text-gray-500 mt-2">
            Kontrol perangkat IoT Panic Button secara real-time
        </p>

    </div>


    <!-- Panic Button -->
    <div class="flex justify-center mt-12">

        <div class="relative pulse rounded-full">

            <div class="w-72 h-72 rounded-full panic-gradient flex items-center justify-center shadow-2xl border-4 border-white">

                <div class="text-center text-white">

                    <span class="material-symbols-outlined text-6xl">
                        emergency
                    </span>

                    <div class="text-4xl font-black tracking-widest mt-2">
                        PANIC
                    </div>

                    <div class="text-sm mt-2 opacity-90">
                        IoT Device Control
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Status -->
    <div class="grid md:grid-cols-2 gap-6 mt-12">

        <div class="bg-white rounded-2xl p-6 shadow-sm border">

            <div class="text-xs uppercase font-bold text-gray-500">
                Status Perangkat
            </div>

            <div class="flex items-center justify-between mt-6">

                <div class="flex items-center gap-3">

                    @if($status)

                        <div class="w-4 h-4 rounded-full bg-green-500"></div>

                        <span class="text-xl font-semibold">
                            Device ON
                        </span>

                    @else

                        <div class="w-4 h-4 rounded-full bg-red-500"></div>

                        <span class="text-xl font-semibold">
                            Device OFF
                        </span>

                    @endif

                </div>

                <span class="text-sm text-gray-500">
                    Real-time
                </span>

            </div>

            <div class="border-t mt-6 pt-4 text-sm text-gray-500 flex justify-between">

                <span>Connection</span>

                <span class="text-green-600 font-medium">
                    Connected
                </span>

            </div>

        </div>


        <!-- Control -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border">

            <div class="text-xs uppercase font-bold text-gray-500">
                Kontrol IoT
            </div>

            <div class="grid grid-cols-2 gap-4 mt-6">

                <form method="POST" action="{{ route('iot.on') }}">

                    @csrf

                    <button
                        class="w-full py-4 rounded-xl bg-green-500 hover:bg-green-600 text-white font-bold transition">

                        <span class="material-symbols-outlined align-middle mr-1">
                            power
                        </span>

                        NYALAKAN

                    </button>

                </form>


                <form method="POST" action="{{ route('iot.off') }}">

                    @csrf

                    <button
                        class="w-full py-4 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold transition">

                        <span class="material-symbols-outlined align-middle mr-1">
                            power_off
                        </span>

                        MATIKAN

                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- Device Information -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border mt-6">

        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-lg">
                Informasi Perangkat
            </h2>

            <span class="text-xs text-gray-500">
                IoT Test
            </span>

        </div>

        <div class="grid md:grid-cols-3 gap-6 mt-6 text-sm">

            <div>

                <div class="text-gray-500">
                    Device ID
                </div>

                <div class="font-semibold mt-1">
                    PB-TEST-001
                </div>

            </div>

            <div>

                <div class="text-gray-500">
                    Status
                </div>

                <div class="font-semibold mt-1">

                    @if($status)

                        <span class="text-green-600">
                            Online / ON
                        </span>

                    @else

                        <span class="text-red-600">
                            Offline / OFF
                        </span>

                    @endif

                </div>

            </div>

            <div>

                <div class="text-gray-500">
                    Last Update
                </div>

                <div class="font-semibold mt-1">
                    Baru saja
                </div>

            </div>

        </div>

    </div>

</main>


<footer class="text-center text-xs text-gray-500 py-6">

    © {{ date('Y') }} Life Media. Panic Button Management System.

</footer>

</body>
</html>`}