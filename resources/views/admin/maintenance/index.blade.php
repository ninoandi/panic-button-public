@extends('layouts.admin')

@section('title', 'IoT Maintenance | Life Media')


@section('content')

<div class="lg:ml-64">


    <div class="mb-6">

        <h1 class="text-2xl font-bold">
            IoT Maintenance
        </h1>

        <p class="text-gray-500">
            Pengaturan dan maintenance perangkat IoT.
        </p>

    </div>


    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">


        {{-- WIFI --}}
        <a
            href="{{ route('admin.device.wifi') }}"
            class="bg-white border rounded-2xl p-6
                   hover:shadow-lg transition">

            <div class="w-12 h-12 rounded-xl
                        bg-orange-100 text-orange-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    wifi
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                Wi-Fi Configuration
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Atur SSID, password dan jaringan perangkat.
            </p>

        </a>


        {{-- MQTT --}}
        <div class="bg-white border rounded-2xl p-6">

            <div class="w-12 h-12 rounded-xl
                        bg-purple-100 text-purple-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    lan
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                MQTT Configuration
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Konfigurasi broker dan topic MQTT.
            </p>

        </div>


        {{-- DIAGNOSTIC --}}
        <div class="bg-white border rounded-2xl p-6">

            <div class="w-12 h-12 rounded-xl
                        bg-blue-100 text-blue-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    monitoring
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                Diagnostics
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Cek kesehatan dan koneksi perangkat.
            </p>

        </div>


        {{-- FIRMWARE --}}
        <div class="bg-white border rounded-2xl p-6">

            <div class="w-12 h-12 rounded-xl
                        bg-green-100 text-green-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    system_update
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                OTA Firmware
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Update firmware perangkat secara remote.
            </p>

            <button class="mt-5 px-4 py-2 rounded-xl
                           bg-green-500 text-white text-sm">

                Upload Firmware

            </button>

        </div>


        {{-- RESTART --}}
        <div class="bg-white border rounded-2xl p-6">

            <div class="w-12 h-12 rounded-xl
                        bg-yellow-100 text-yellow-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    restart_alt
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                Restart Device
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Restart perangkat dari jarak jauh.
            </p>

            <button class="mt-5 px-4 py-2 rounded-xl
                           border text-sm">

                Restart

            </button>

        </div>


        {{-- RESET --}}
        <div class="bg-white border rounded-2xl p-6">

            <div class="w-12 h-12 rounded-xl
                        bg-red-100 text-red-500
                        flex items-center justify-center">

                <span class="material-symbols-outlined">
                    delete_forever
                </span>

            </div>

            <h2 class="font-semibold mt-5">
                Factory Reset
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Mengembalikan perangkat ke konfigurasi awal.
            </p>

            <button class="mt-5 px-4 py-2 rounded-xl
                           border border-red-300
                           text-red-500 text-sm">

                Factory Reset

            </button>

        </div>

    </div>

</div>

@endsection