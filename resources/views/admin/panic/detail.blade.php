@extends('layouts.admin')

@section('title', 'Detail Panic | Life Media')


@section('content')

<div class="lg:ml-64">


    <div class="mb-6">

        <a
            href="{{ route('admin.panic') }}"
            class="text-sm text-gray-400">

            ← Kembali ke Panic Monitoring

        </a>

        <h1 class="text-2xl font-bold mt-3">
            Detail Panic
        </h1>

    </div>


    <div class="grid xl:grid-cols-3 gap-6">


        {{-- USER --}}
        <div class="xl:col-span-2 bg-white border rounded-2xl p-6">

            <div class="flex items-center gap-4 mb-6">

                <div class="w-14 h-14 rounded-full
                            bg-pink-100 flex items-center
                            justify-center text-pink-500">

                    <span class="material-symbols-outlined text-3xl">
                        person
                    </span>

                </div>

                <div>

                    <h2 class="font-bold text-lg">
                        Budi Santoso
                    </h2>

                    <p class="text-gray-500">
                        Panic Button PB-001
                    </p>

                </div>

            </div>


            <div class="grid md:grid-cols-2 gap-5">


                <div>

                    <p class="text-xs text-gray-400">
                        Nomor HP
                    </p>

                    <p class="font-semibold">
                        081234567890
                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        Device
                    </p>

                    <p class="font-semibold">
                        PB-001
                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        Lokasi
                    </p>

                    <p class="font-semibold">
                        Gedung A
                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        Koordinat
                    </p>

                    <p class="font-semibold">
                        -8.1725, 113.7008
                    </p>

                </div>

            </div>


            <div class="h-56 bg-gray-100 rounded-xl
                        mt-6 flex items-center justify-center">

                <div class="text-center text-gray-500">

                    <span class="material-symbols-outlined text-5xl">
                        location_on
                    </span>

                    <p>
                        Lokasi Panic
                    </p>

                </div>

            </div>

        </div>


        {{-- TIMELINE --}}
        <div class="bg-white border rounded-2xl p-6">

            <h2 class="font-semibold mb-6">
                Timeline Penanganan
            </h2>


            <div class="space-y-6">


                <div class="flex gap-3">

                    <div class="w-3 h-3 rounded-full
                                bg-red-500 mt-1"></div>

                    <div>

                        <p class="font-semibold text-sm">
                            Panic Dikirim
                        </p>

                        <p class="text-xs text-gray-400">
                            14:20
                        </p>

                    </div>

                </div>


                <div class="flex gap-3">

                    <div class="w-3 h-3 rounded-full
                                bg-green-500 mt-1"></div>

                    <div>

                        <p class="font-semibold text-sm">
                            Laporan Diterima
                        </p>

                        <p class="text-xs text-gray-400">
                            14:21
                        </p>

                    </div>

                </div>


                <div class="flex gap-3">

                    <div class="w-3 h-3 rounded-full
                                bg-green-500 mt-1"></div>

                    <div>

                        <p class="font-semibold text-sm">
                            Petugas Ditugaskan
                        </p>

                        <p class="text-xs text-gray-400">
                            14:22
                        </p>

                    </div>

                </div>


                <div class="flex gap-3">

                    <div class="w-3 h-3 rounded-full
                                bg-gray-300 mt-1"></div>

                    <div>

                        <p class="font-semibold text-sm">
                            Petugas Menuju Lokasi
                        </p>

                        <p class="text-xs text-gray-400">
                            Menunggu
                        </p>

                    </div>

                </div>


                <div class="flex gap-3">

                    <div class="w-3 h-3 rounded-full
                                bg-gray-300 mt-1"></div>

                    <div>

                        <p class="font-semibold text-sm">
                            Selesai
                        </p>

                        <p class="text-xs text-gray-400">
                            Menunggu
                        </p>

                    </div>

                </div>

            </div>


            <div class="border-t mt-6 pt-5 space-y-2">


                <button class="w-full py-3 rounded-xl
                               life-gradient text-white font-semibold">

                    Assign Petugas

                </button>


                <button class="w-full py-3 rounded-xl
                               border font-semibold">

                    Hubungi Pengguna

                </button>


                <button class="w-full py-3 rounded-xl
                               bg-green-500 text-white font-semibold">

                    Proses

                </button>


                <button class="w-full py-3 rounded-xl
                               bg-gray-100 font-semibold">

                    Selesai

                </button>

            </div>

        </div>

    </div>

</div>

@endsection