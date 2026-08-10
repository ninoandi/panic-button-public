@extends('layouts.admin')

@section('title', 'Device Monitoring | Life Media')


@section('content')

<div class="lg:ml-64">


    <div class="mb-6">

        <h1 class="text-2xl font-bold">
            Device Monitoring
        </h1>

        <p class="text-gray-500">
            Monitor kondisi seluruh perangkat IoT secara real-time.
        </p>

    </div>


    {{-- SUMMARY --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">


        <div class="bg-white border rounded-2xl p-5">

            <p class="text-xs text-gray-500">
                Total Device
            </p>

            <h2 class="text-3xl font-bold mt-2">
                24
            </h2>

        </div>


        <div class="bg-white border rounded-2xl p-5">

            <p class="text-xs text-gray-500">
                Online
            </p>

            <h2 class="text-3xl font-bold text-green-500 mt-2">
                22
            </h2>

        </div>


        <div class="bg-white border rounded-2xl p-5">

            <p class="text-xs text-gray-500">
                Offline
            </p>

            <h2 class="text-3xl font-bold text-red-500 mt-2">
                2
            </h2>

        </div>


        <div class="bg-white border rounded-2xl p-5">

            <p class="text-xs text-gray-500">
                Maintenance
            </p>

            <h2 class="text-3xl font-bold text-orange-500 mt-2">
                1
            </h2>

        </div>

    </div>


    {{-- TABLE --}}
    <div class="bg-white border rounded-2xl overflow-hidden">

        <div class="p-5 border-b flex flex-col md:flex-row
                    gap-3 md:items-center md:justify-between">

            <div>

                <h2 class="font-semibold">
                    Daftar Perangkat
                </h2>

            </div>


            <div class="flex gap-3">

                <input
                    type="text"
                    placeholder="Cari device..."
                    class="border rounded-xl px-4 py-2 text-sm">

                <select class="border rounded-xl px-4 py-2 text-sm">

                    <option>
                        Semua Status
                    </option>

                    <option>
                        Online
                    </option>

                    <option>
                        Offline
                    </option>

                </select>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left p-4">
                            Device ID
                        </th>

                        <th class="text-left p-4">
                            Nama Device
                        </th>

                        <th class="text-left p-4">
                            Lokasi
                        </th>

                        <th class="text-left p-4">
                            Status
                        </th>

                        <th class="text-left p-4">
                            Battery
                        </th>

                        <th class="text-left p-4">
                            Signal
                        </th>

                        <th class="text-left p-4">
                            Last Seen
                        </th>

                        <th class="text-left p-4">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">


                    @foreach([
                        ['PB-001','Panic Button Lobby','Gedung A','Online','92%','-58 dBm','10 detik'],
                        ['PB-002','Panic Button Gudang','Gudang','Online','87%','-60 dBm','1 menit'],
                        ['PB-003','Panic Button Parkir','Area Parkir','Offline','0%','-','2 jam'],
                        ['PB-004','Panic Button Lantai 2','Lantai 2','Online','76%','-62 dBm','3 menit'],
                        ['PB-005','Panic Button Kantor','Ruang Kantor','Maintenance','65%','-70 dBm','5 menit']
                    ] as $device)

                    <tr class="hover:bg-gray-50">


                        <td class="p-4 font-semibold">
                            {{ $device[0] }}
                        </td>


                        <td class="p-4">
                            {{ $device[1] }}
                        </td>


                        <td class="p-4 text-gray-500">
                            {{ $device[2] }}
                        </td>


                        <td class="p-4">

                            @if($device[3] === 'Online')

                                <span class="px-3 py-1 rounded-full
                                             bg-green-100 text-green-600
                                             text-xs font-semibold">

                                    ● Online

                                </span>

                            @elseif($device[3] === 'Offline')

                                <span class="px-3 py-1 rounded-full
                                             bg-red-100 text-red-600
                                             text-xs font-semibold">

                                    ● Offline

                                </span>

                            @else

                                <span class="px-3 py-1 rounded-full
                                             bg-orange-100 text-orange-600
                                             text-xs font-semibold">

                                    ● Maintenance

                                </span>

                            @endif

                        </td>


                        <td class="p-4">
                            {{ $device[4] }}
                        </td>


                        <td class="p-4">
                            {{ $device[5] }}
                        </td>


                        <td class="p-4 text-gray-500">
                            {{ $device[6] }}
                        </td>


                        <td class="p-4">

                            <a
                                href="{{ route('admin.device.detail') }}"
                                class="text-pink-500 font-semibold">

                                Detail

                            </a>

                        </td>


                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection