@extends('layouts.app')

@section('title', 'Detail Panic')

@section('content')

    <h1>Detail Laporan Panic</h1>

    <a href="{{ route('admin.panic.index') }}">
        ← Kembali ke Monitoring Panic
    </a>

    <hr>


    <h2>Informasi Pelapor</h2>

    <p>
        <strong>Nama:</strong>
        {{ $panicReport->user?->name ?? '-' }}
    </p>

    <p>
        <strong>Email:</strong>
        {{ $panicReport->user?->email ?? '-' }}
    </p>

    <p>
        <strong>No. HP:</strong>
        {{ $panicReport->user?->phone ?? '-' }}
    </p>


    <hr>


    <h2>Informasi Kejadian</h2>

    <p>
        <strong>Jenis Kejadian:</strong>
        {{ $panicReport->incident_type }}
    </p>

    <p>
        <strong>Deskripsi:</strong>
        {{ $panicReport->description }}
    </p>

    <p>
        <strong>Tingkat Darurat:</strong>
        {{ ucfirst($panicReport->emergency_level) }}
    </p>

    <p>
        <strong>Prioritas:</strong>
        {{ ucfirst($panicReport->priority) }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ ucfirst($panicReport->status) }}
    </p>


    <hr>


    <h2>Lokasi</h2>

    <p>
        <strong>Lokasi:</strong>
        {{ $panicReport->location ?? '-' }}
    </p>

    <p>
        <strong>Latitude:</strong>
        {{ $panicReport->latitude ?? '-' }}
    </p>

    <p>
        <strong>Longitude:</strong>
        {{ $panicReport->longitude ?? '-' }}
    </p>


    <hr>


    <h2>Waktu Laporan</h2>

    <p>
        {{ $panicReport->reported_at?->format('d-m-Y H:i:s') }}
    </p>


    @if ($panicReport->photo)

        <hr>

        <h2>Foto Kejadian</h2>

        <img
            src="{{ asset('storage/' . $panicReport->photo) }}"
            alt="Foto kejadian"
            width="400"
        >

    @endif

@endsection