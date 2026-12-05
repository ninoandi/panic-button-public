@extends('layouts.app')

@section('title', 'Monitoring Panic')

@section('content')

    <h1>Monitoring Panic</h1>

    <p>
        Daftar laporan keadaan darurat yang masuk ke sistem.
    </p>

    <hr>

    @if (session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif


    @if ($reports->count() > 0)

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
                    <th>Jenis Kejadian</th>
                    <th>Tingkat Darurat</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($reports as $report)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $report->user?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $report->incident_type }}
                        </td>

                        <td>
                            {{ ucfirst($report->emergency_level) }}
                        </td>

                        <td>
                            {{ ucfirst($report->priority) }}
                        </td>

                        <td>
                            {{ ucfirst($report->status) }}
                        </td>

                        <td>
                            {{ $report->reported_at?->format('d-m-Y H:i') }}
                        </td>

                        <td>

                            <a href="{{ route('admin.panic.show', $report) }}">
                                Detail
                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <br>

        {{ $reports->links() }}

    @else

        <p>
            Belum ada laporan panic.
        </p>

    @endif

@endsection