@extends('layouts.admin')

@section('title', 'Device Detail | Life Media')


@section('content')

<div class="lg:ml-64">


    <div class="flex justify-between items-center mb-6">

        <div>

            <p class="text-sm text-gray-400">
                Device Management / Detail
            </p>

            <h1 class="text-2xl font-bold mt-1">
                PB-001
            </h1>

            <p class="text-gray-500">
                Panic Button Lobby Utama
            </p>

        </div>


        <span class="px-4 py-2 bg-green-100
                     text-green-600 rounded-full text-sm font-semibold">

            ● Online

        </span>

    </div>


    <div class="grid xl:grid-cols-3 gap-6">


        {{-- DEVICE --}}
        <div class="xl:col-span-2 bg-white border rounded-2xl p-6">

            <h2 class="font-semibold mb-5">
                Informasi Perangkat
            </h2>


            <div class="grid md:grid-cols-2 gap-5">


                <div>
                    <p class="text-xs text-gray-400">
                        Device ID
                    </p>

                    <p class="font-semibold mt-1">
                        PB-001
                    </p>
                </div>


                <div>
                    <p class="text-xs text-gray-400">
                        MAC Address
                    </p>

                    <p class="font-semibold mt-1">
                        XX:XX:XX:XX:XX:XX
                    </p>
                </div>


                <div>
                    <p class="text-xs text-gray-400">
                        Serial Number
                    </p>

                    <p class="font-semibold mt-1">
                        LM-PB-001
                    </p>
                </div>


                <div>
                    <p class="text-xs text-gray-400">
                        Firmware
                    </p>

                    <p class="font-semibold mt-1">
                        v1.2.4
                    </p>
                </div>


                <div>
                    <p class="text-xs text-gray-400">
                        IP Address
                    </p>

                    <p class="font-semibold mt-1">
                        192.168.1.105
                    </p>
                </div>


                <div>
                    <p class="text-xs text-gray-400">
                        MQTT
                    </p>

                    <p class="font-semibold text-green-500 mt-1">
                        Connected
                    </p>
                </div>

            </div>

        </div>


        {{-- PERFORMANCE --}}
        <div class="bg-white border rounded-2xl p-6">

            <h2 class="font-semibold mb-5">
                Device Health
            </h2>


            <div class="space-y-5">


                <div>

                    <div class="flex justify-between text-sm">

                        <span>
                            Battery
                        </span>

                        <b>
                            92%
                        </b>

                    </div>

                    <div class="h-2 bg-gray-100 rounded-full mt-2">

                        <div class="h-2 bg-green-500
                                    rounded-full w-[92%]"></div>

                    </div>

                </div>


                <div>

                    <div class="flex justify-between text-sm">

                        <span>
                            CPU Usage
                        </span>

                        <b>
                            23%
                        </b>

                    </div>

                    <div class="h-2 bg-gray-100 rounded-full mt-2">

                        <div class="h-2 bg-blue-500
                                    rounded-full w-[23%]"></div>

                    </div>

                </div>


                <div>

                    <div class="flex justify-between text-sm">

                        <span>
                            Memory
                        </span>

                        <b>
                            41%
                        </b>

                    </div>

                    <div class="h-2 bg-gray-100 rounded-full mt-2">

                        <div class="h-2 bg-purple-500
                                    rounded-full w-[41%]"></div>

                    </div>

                </div>


                <div>

                    <div class="flex justify-between text-sm">

                        <span>
                            WiFi Signal
                        </span>

                        <b>
                            -58 dBm
                        </b>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ACTION --}}
    <div class="bg-white border rounded-2xl p-6 mt-6">

        <h2 class="font-semibold mb-5">
            Device Control
        </h2>


        <div class="flex flex-wrap gap-3">


            <form method="POST" action="{{ route('iot.on') }}">

                @csrf

                <button
                    class="px-5 py-3 rounded-xl
                           bg-green-500 text-white
                           font-semibold">

                    ON

                </button>

            </form>


            <form method="POST" action="{{ route('iot.off') }}">

                @csrf

                <button
                    class="px-5 py-3 rounded-xl
                           bg-red-500 text-white
                           font-semibold">

                    OFF

                </button>

            </form>


            <button class="px-5 py-3 rounded-xl border">

                Restart Device

            </button>


            <a
                href="{{ route('admin.device.wifi') }}"
                class="px-5 py-3 rounded-xl
                       life-gradient text-white font-semibold">

                Wi-Fi Configuration

            </a>


            <button class="px-5 py-3 rounded-xl border">

                OTA Firmware

            </button>


            <button class="px-5 py-3 rounded-xl border text-red-500">

                Factory Reset

            </button>

        </div>

    </div>

</div>

@endsection