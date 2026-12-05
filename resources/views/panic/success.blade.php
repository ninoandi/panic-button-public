@extends('layouts.app')

@section('title', 'Laporan Berhasil')

@section('content')

    <h1>Laporan Berhasil Dikirim</h1>

    <p>
        Laporan keadaan darurat telah berhasil dikirim.
    </p>

    <p>
        Petugas akan menerima dan menangani laporan tersebut.
    </p>

    @if (session('success'))
        <p>
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('user.dashboard') }}">
        Kembali ke Dashboard
    </a>

@endsection