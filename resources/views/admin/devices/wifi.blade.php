@extends('layouts.admin')

@section('title', 'Wi-Fi Configuration | Life Media')


@section('content')

<div class="lg:ml-64 max-w-5xl">


    <div class="mb-6">

        <p class="text-sm text-gray-400">
            Device Management / Wi-Fi Configuration
        </p>

        <h1 class="text-2xl font-bold mt-1">
            Konfigurasi Wi-Fi IoT
        </h1>

        <p class="text-gray-500">
            Atur koneksi jaringan perangkat Panic Button.
        </p>

    </div>


    <div class="grid lg:grid-cols-3 gap-6">


        {{-- DEVICE --}}
        <div class="bg-white border rounded-2xl p-6">

            <h2 class="font-semibold">
                Informasi Device
            </h2>


            <div class="mt-6 flex items-center gap-4">

                <div class="w-14 h-14 rounded-xl
                            bg-orange-100 text-orange-500
                            flex items-center justify-center">

                    <span class="material-symbols-outlined text-3xl">
                        devices
                    </span>

                </div>


                <div>

                    <h3 class="font-bold">
                        PB-001
                    </h3>

                    <p class="text-xs text-gray-500">
                        Panic Button Lobby Utama
                    </p>

                    <span class="inline-block mt-2
                                 px-2 py-1 rounded-full
                                 bg-green-100 text-green-600
                                 text-xs">

                        ● Online

                    </span>

                </div>

            </div>


            <div class="border-t mt-6 pt-5 space-y-4">


                <div>

                    <p class="text-xs text-gray-400">
                        Current SSID
                    </p>

                    <p class="font-semibold">
                        LifeMedia-Office
                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        Signal
                    </p>

                    <p class="font-semibold">
                        -58 dBm
                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        IP Address
                    </p>

                    <p class="font-semibold">
                        192.168.1.105
                    </p>

                </div>

            </div>

        </div>


        {{-- WIFI FORM --}}
        <div class="lg:col-span-2 bg-white border rounded-2xl p-6">

            <h2 class="font-semibold text-lg">
                Wi-Fi Configuration
            </h2>


            <form class="mt-6 space-y-5">


                <div>

                    <label class="text-sm font-medium">
                        SSID
                    </label>

                    <input
                        type="text"
                        value="LifeMedia-Office"
                        class="w-full mt-2 border rounded-xl
                               px-4 py-3 outline-none
                               focus:ring-2 focus:ring-pink-200">

                </div>


                <div>

                    <label class="text-sm font-medium">
                        Password
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            value="password123"
                            class="w-full mt-2 border rounded-xl
                                   px-4 py-3">

                    </div>

                </div>


                <div>

                    <label class="text-sm font-medium">
                        Security
                    </label>

                    <select
                        class="w-full mt-2 border rounded-xl
                               px-4 py-3">

                        <option>
                            WPA2
                        </option>

                        <option>
                            WPA3
                        </option>

                    </select>

                </div>


                <div class="border-t pt-5">

                    <h3 class="font-semibold mb-4">
                        IP Configuration
                    </h3>


                    <div class="flex gap-6 mb-4">

                        <label class="flex items-center gap-2">

                            <input
                                type="radio"
                                name="ip"
                                checked>

                            DHCP

                        </label>


                        <label class="flex items-center gap-2">

                            <input
                                type="radio"
                                name="ip">

                            Static IP

                        </label>

                    </div>


                    <div class="grid md:grid-cols-3 gap-4">


                        <div>

                            <label class="text-xs text-gray-500">
                                IP Address
                            </label>

                            <input
                                value="192.168.1.105"
                                class="w-full mt-1 border rounded-xl px-3 py-2">

                        </div>


                        <div>

                            <label class="text-xs text-gray-500">
                                Gateway
                            </label>

                            <input
                                value="192.168.1.1"
                                class="w-full mt-1 border rounded-xl px-3 py-2">

                        </div>


                        <div>

                            <label class="text-xs text-gray-500">
                                DNS
                            </label>

                            <input
                                value="8.8.8.8"
                                class="w-full mt-1 border rounded-xl px-3 py-2">

                        </div>

                    </div>

                </div>


                <div class="flex justify-end gap-3 pt-4">


                    <button
                        type="button"
                        class="px-5 py-3 rounded-xl border
                               font-semibold">

                        <span class="material-symbols-outlined align-middle">
                            wifi_find
                        </span>

                        Test Connection

                    </button>


                    <button
                        type="submit"
                        class="px-5 py-3 rounded-xl
                               life-gradient text-white
                               font-semibold">

                        Simpan Konfigurasi

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection