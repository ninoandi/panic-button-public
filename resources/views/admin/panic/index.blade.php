@extends('layouts.admin')

@section('title', 'Panic Monitoring | Life Media')


@section('content')

<div class="lg:ml-64">


    <div class="flex flex-col md:flex-row
                md:items-center md:justify-between mb-6">

        <div>

            <h1 class="text-2xl font-bold">
                Panic Monitoring
            </h1>

            <p class="text-gray-500">
                Monitoring laporan panic secara real-time.
            </p>

        </div>


        <div class="mt-4 md:mt-0">

            <span class="px-4 py-2 rounded-full
                         bg-red-100 text-red-600
                         text-sm font-semibold">

                🔴 1 Panic Aktif

            </span>

        </div>

    </div>


    <div class="bg-white border rounded-2xl overflow-hidden">


        <div class="p-5 border-b flex justify-between">

            <input
                type="text"
                placeholder="Cari pengguna..."
                class="border rounded-xl px-4 py-2 text-sm">

            <button class="border rounded-xl px-4 py-2 text-sm">
                Filter
            </button>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left p-4">
                            No
                        </th>

                        <th class="text-left p-4">
                            Pengguna
                        </th>

                        <th class="text-left p-4">
                            Device
                        </th>

                        <th class="text-left p-4">
                            Lokasi
                        </th>

                        <th class="text-left p-4">
                            Waktu
                        </th>

                        <th class="text-left p-4">
                            Status
                        </th>

                        <th class="text-left p-4">
                            Prioritas
                        </th>

                        <th class="text-left p-4">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">


                    <tr>

                        <td class="p-4">
                            1
                        </td>

                        <td class="p-4 font-semibold">
                            Budi Santoso
                        </td>

                        <td class="p-4">
                            PB-001
                        </td>

                        <td class="p-4">
                            Gedung A
                        </td>

                        <td class="p-4">
                            14:20:15
                        </td>

                        <td class="p-4">

                            <span class="bg-red-100 text-red-600
                                         px-3 py-1 rounded-full text-xs">

                                Aktif

                            </span>

                        </td>

                        <td class="p-4">

                            <span class="bg-red-100 text-red-600
                                         px-3 py-1 rounded-full text-xs">

                                High

                            </span>

                        </td>

                        <td class="p-4">

                            <a
                                href="{{ route('admin.panic.detail') }}"
                                class="text-pink-500 font-semibold">

                                Detail

                            </a>

                        </td>

                    </tr>


                    <tr>

                        <td class="p-4">
                            2
                        </td>

                        <td class="p-4 font-semibold">
                            Siti Aminah
                        </td>

                        <td class="p-4">
                            PB-012
                        </td>

                        <td class="p-4">
                            Lobby Utama
                        </td>

                        <td class="p-4">
                            11:26:10
                        </td>

                        <td class="p-4">

                            <span class="bg-green-100 text-green-600
                                         px-3 py-1 rounded-full text-xs">

                                Selesai

                            </span>

                        </td>

                        <td class="p-4">

                            Medium

                        </td>

                        <td class="p-4">

                            <a
                                href="#"
                                class="text-pink-500 font-semibold">

                                Detail

                            </a>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection