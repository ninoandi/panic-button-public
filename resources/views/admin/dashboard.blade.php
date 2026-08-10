@extends('layouts.admin')

@section('title', 'Dashboard | Life Media')


@section('content')

<div class="lg:ml-64">


    {{-- HEADER --}}
    <div class="mb-8">

        <h1 class="text-2xl lg:text-3xl font-bold">
            Welcome, Admin 👋
        </h1>

        <p class="text-gray-500 mt-1">
            Pantau dan kelola perangkat IoT Panic Button secara real-time.
        </p>

    </div>


    {{-- KPI --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">


        {{-- Total Device --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-orange-100
                        text-orange-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    devices
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Total Device
            </p>

            <h2 class="text-2xl font-bold mt-1">
                24
            </h2>

        </div>


        {{-- Online --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-green-100
                        text-green-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    wifi
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Device Online
            </p>

            <h2 class="text-2xl font-bold mt-1">
                22
            </h2>

        </div>


        {{-- Offline --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-gray-100
                        text-gray-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    wifi_off
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Device Offline
            </p>

            <h2 class="text-2xl font-bold mt-1">
                2
            </h2>

        </div>


        {{-- Panic --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-red-100
                        text-red-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    emergency
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Panic Hari Ini
            </p>

            <h2 class="text-2xl font-bold mt-1">
                3
            </h2>

        </div>


        {{-- Active --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-pink-100
                        text-pink-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    notification_important
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Panic Aktif
            </p>

            <h2 class="text-2xl font-bold mt-1 text-red-500">
                1
            </h2>

        </div>


        {{-- Maintenance --}}
        <div class="bg-white rounded-2xl border p-5">

            <div class="w-10 h-10 rounded-xl bg-blue-100
                        text-blue-500 flex items-center justify-center">

                <span class="material-symbols-outlined">
                    build
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-4">
                Maintenance
            </p>

            <h2 class="text-2xl font-bold mt-1">
                1
            </h2>

        </div>

    </div>


    {{-- CHART --}}
    <div class="grid xl:grid-cols-3 gap-6 mb-6">


        <div class="xl:col-span-2 bg-white rounded-2xl border p-6">

            <div class="flex justify-between mb-5">

                <div>

                    <h2 class="font-semibold">
                        Statistik Panic
                    </h2>

                    <p class="text-xs text-gray-400">
                        7 hari terakhir
                    </p>

                </div>

                <select class="border rounded-lg px-3 py-2 text-xs">

                    <option>
                        7 Hari
                    </option>

                    <option>
                        30 Hari
                    </option>

                </select>

            </div>

            <canvas id="panicChart" height="100"></canvas>

        </div>


        {{-- DEVICE STATUS --}}
        <div class="bg-white rounded-2xl border p-6">

            <h2 class="font-semibold">
                Status Perangkat
            </h2>

            <div class="h-56 flex justify-center items-center">

                <canvas id="deviceChart"></canvas>

            </div>

            <div class="flex justify-center gap-5 text-xs">

                <span>
                    🟢 Online 22
                </span>

                <span>
                    ⚫ Offline 2
                </span>

            </div>

        </div>

    </div>


    {{-- LOWER --}}
    <div class="grid xl:grid-cols-2 gap-6">


        {{-- LIVE MAP --}}
        <div class="bg-white rounded-2xl border p-6">

            <div class="flex justify-between mb-4">

                <h2 class="font-semibold">
                    Live Map
                </h2>

                <a href="#" class="text-xs text-pink-500">
                    Lihat Map
                </a>

            </div>

            <div class="h-72 bg-slate-200 rounded-xl
                        flex items-center justify-center">

                <div class="text-center text-gray-500">

                    <span class="material-symbols-outlined text-5xl">
                        map
                    </span>

                    <p class="text-sm mt-2">
                        Live Map Monitoring
                    </p>

                    <p class="text-xs">
                        24 perangkat terdaftar
                    </p>

                </div>

            </div>

        </div>


        {{-- ACTIVITY --}}
        <div class="bg-white rounded-2xl border p-6">

            <div class="flex justify-between mb-4">

                <h2 class="font-semibold">
                    Aktivitas Terbaru
                </h2>

                <a href="#" class="text-xs text-pink-500">
                    Lihat Semua
                </a>

            </div>


            <div class="space-y-4">


                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-red-100
                                text-red-500 flex items-center justify-center">

                        <span class="material-symbols-outlined">
                            emergency
                        </span>

                    </div>

                    <div class="flex-1">

                        <p class="text-sm font-semibold">
                            Panic Button PB-001 aktif
                        </p>

                        <p class="text-xs text-gray-400">
                            Gedung A • 14:20
                        </p>

                    </div>

                </div>


                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-green-100
                                text-green-500 flex items-center justify-center">

                        <span class="material-symbols-outlined">
                            wifi
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold">
                            PB-023 Online
                        </p>

                        <p class="text-xs text-gray-400">
                            Lobby Selatan • 14:18
                        </p>

                    </div>

                </div>


                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-orange-100
                                text-orange-500 flex items-center justify-center">

                        <span class="material-symbols-outlined">
                            build
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold">
                            Maintenance PB-007
                        </p>

                        <p class="text-xs text-gray-400">
                            Firmware Update • 14:10
                        </p>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

const panicCtx =
    document.getElementById('panicChart');

new Chart(panicCtx, {

    type: 'line',

    data: {

        labels: [
            '6 Mei',
            '7 Mei',
            '8 Mei',
            '9 Mei',
            '10 Mei',
            '11 Mei',
            '12 Mei'
        ],

        datasets: [{

            label: 'Panic',

            data: [
                2,
                4,
                5,
                4,
                8,
                5,
                5
            ],

            borderWidth: 3,

            tension: .4,

            fill: true

        }]

    },

    options: {

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {

            y: {
                beginAtZero: true
            }

        }

    }

});


const deviceCtx =
    document.getElementById('deviceChart');

new Chart(deviceCtx, {

    type: 'doughnut',

    data: {

        labels: [
            'Online',
            'Offline'
        ],

        datasets: [{

            data: [
                22,
                2
            ]

        }]

    },

    options: {

        plugins: {

            legend: {
                display: false
            }

        }

    }

});

</script>

@endpush