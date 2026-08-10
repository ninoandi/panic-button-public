@extends('layouts.user')

@section('title', 'Tracking Panic | Life Media')


@section('content')

<div class="min-h-screen max-w-md mx-auto bg-white shadow-xl">


    <header class="px-6 py-5 border-b">

        <a
            href="{{ route('user.dashboard') }}"
            class="text-gray-500">

            ← Kembali

        </a>

        <h1 class="font-bold text-xl mt-4">
            Panic Sedang Ditangani
        </h1>

    </header>


    <main class="px-6 py-8">


        <div class="bg-red-50 rounded-2xl p-6 text-center">

            <span class="material-symbols-outlined
                         text-red-500 text-6xl">

                emergency

            </span>

            <h2 class="text-xl font-bold text-red-600 mt-3">
                PANIC AKTIF
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Petugas sedang menangani laporan Anda.
            </p>

        </div>


        <div class="mt-10">


            <div class="flex gap-4">


                <div class="flex flex-col items-center">

                    <div class="w-4 h-4 rounded-full
                                bg-red-500"></div>

                    <div class="w-0.5 h-20 bg-gray-200"></div>

                </div>


                <div>

                    <p class="font-semibold">
                        Panic Dikirim
                    </p>

                    <p class="text-xs text-gray-400">
                        14:20
                    </p>

                </div>

            </div>


            <div class="flex gap-4">


                <div class="flex flex-col items-center">

                    <div class="w-4 h-4 rounded-full
                                bg-green-500"></div>

                    <div class="w-0.5 h-20 bg-gray-200"></div>

                </div>


                <div>

                    <p class="font-semibold">
                        Laporan Diterima
                    </p>

                    <p class="text-xs text-gray-400">
                        14:21
                    </p>

                </div>

            </div>


            <div class="flex gap-4">


                <div class="flex flex-col items-center">

                    <div class="w-4 h-4 rounded-full
                                bg-green-500"></div>

                    <div class="w-0.5 h-20 bg-gray-200"></div>

                </div>


                <div>

                    <p class="font-semibold">
                        Petugas Ditugaskan
                    </p>

                    <p class="text-xs text-gray-400">
                        14:22
                    </p>

                </div>

            </div>


            <div class="flex gap-4">

                <div class="w-4 h-4 rounded-full
                            bg-gray-300"></div>

                <div>

                    <p class="font-semibold text-gray-400">
                        Petugas Menuju Lokasi
                    </p>

                    <p class="text-xs text-gray-400">
                        Menunggu
                    </p>

                </div>

            </div>


        </div>

    </main>

</div>

@endsection