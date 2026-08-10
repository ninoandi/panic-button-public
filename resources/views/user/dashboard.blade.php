@extends('layouts.user')

@section('title', 'Panic Button | Life Media')


@section('content')

<div class="min-h-screen max-w-md mx-auto bg-white shadow-xl">


    {{-- HEADER --}}
    <header class="px-6 py-5 border-b
                   flex justify-between items-center">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-full panic-gradient"></div>

            <div>

                <div class="font-bold">
                    Life Media
                </div>

                <div class="text-[10px] text-gray-400">
                    Panic Button

                </div>

            </div>

        </div>


        <button>

            <span class="material-symbols-outlined">
                notifications
            </span>

        </button>

    </header>


    <main class="px-6 py-8">


        <div class="text-center">

            <p class="text-gray-500">
                Halo, Budi 👋
            </p>

            <h1 class="text-2xl font-bold mt-1">
                Panic Button
            </h1>

        </div>


        {{-- DEVICE --}}
        <div class="mt-6 bg-green-50 border
                    border-green-200 rounded-2xl p-4
                    flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500">
                    Device Status
                </p>

                <p class="font-bold text-green-600">
                    ● Online
                </p>

            </div>


            <span class="material-symbols-outlined
                         text-green-500 text-3xl">

                check_circle

            </span>

        </div>


        {{-- PANIC BUTTON --}}
        <div class="flex justify-center py-14">

            <form method="POST" action="{{ route('iot.on') }}">

                @csrf

                <button
                    type="submit"
                    class="w-64 h-64 rounded-full
                           panic-gradient
                           text-white
                           panic-shadow
                           border-8 border-white
                           flex flex-col
                           items-center
                           justify-center
                           active:scale-95
                           transition">

                    <span
                        class="material-symbols-outlined text-6xl">

                        emergency

                    </span>

                    <span class="text-4xl font-black mt-2">
                        PANIC
                    </span>

                    <span class="text-xs mt-2">
                        Tekan jika darurat
                    </span>

                </button>

            </form>

        </div>


        {{-- STATUS --}}
        <div class="bg-gray-50 rounded-2xl p-5">

            <h2 class="font-semibold">
                Status Penanganan
            </h2>

            <div class="flex gap-3 mt-4">

                <span class="material-symbols-outlined
                             text-green-500">

                    check_circle

                </span>

                <div>

                    <p class="font-medium">
                        Tidak ada panic aktif
                    </p>

                    <p class="text-xs text-gray-400">
                        Anda dalam kondisi aman.
                    </p>

                </div>

            </div>

        </div>


        {{-- HISTORY --}}
        <div class="mt-6">

            <div class="flex justify-between">

                <h2 class="font-semibold">
                    Riwayat Panic
                </h2>

                <a class="text-xs text-pink-500">
                    Lihat Semua
                </a>

            </div>


            <div class="mt-4 space-y-3">


                <div class="border rounded-xl p-4
                            flex justify-between">

                    <div>

                        <p class="font-medium">
                            Panic Button
                        </p>

                        <p class="text-xs text-gray-400">
                            02 Mei 2026 • 14:20
                        </p>

                    </div>

                    <span class="text-xs bg-green-100
                                 text-green-600
                                 px-3 py-1 rounded-full h-fit">

                        Selesai

                    </span>

                </div>


            </div>

        </div>

    </main>


    {{-- BOTTOM NAV --}}
    <nav class="fixed bottom-0
                max-w-md w-full
                bg-white border-t
                flex justify-around py-3">

        <a class="text-pink-500 text-center">

            <span class="material-symbols-outlined">
                home
            </span>

            <p class="text-[10px]">
                Beranda
            </p>

        </a>


        <a class="text-gray-400 text-center">

            <span class="material-symbols-outlined">
                history
            </span>

            <p class="text-[10px]">
                Riwayat
            </p>

        </a>


        <a
            href="{{ route('user.tracking') }}"
            class="text-gray-400 text-center">

            <span class="material-symbols-outlined">
                location_on
            </span>

            <p class="text-[10px]">
                Tracking
            </p>

        </a>


        <a class="text-gray-400 text-center">

            <span class="material-symbols-outlined">
                person
            </span>

            <p class="text-[10px]">
                Profile
            </p>

        </a>

    </nav>

</div>

@endsection