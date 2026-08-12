@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')

    <h1>User Dashboard</h1>

    <p>
        Selamat datang,
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <p>
        Email:
        {{ auth()->user()->email }}
    </p>

    <p>
        Role:
        {{ auth()->user()->role }}
    </p>

    <hr>

    <h2>Pengguna</h2>

    <p>
        Anda dapat menggunakan sistem
        Life Media Panic Button untuk mengirim laporan keadaan darurat.
    </p>

    <hr>

    <h2>Keadaan Darurat?</h2>

    <p>
        Jika Anda berada dalam keadaan darurat,
        gunakan tombol berikut untuk mengirim laporan.
    </p>

    <a href="{{ route('panic.create') }}">
        PANIC BUTTON
    </a>

@endsection