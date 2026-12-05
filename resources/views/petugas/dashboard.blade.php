@extends('layouts.app')

@section('title', 'Petugas Dashboard')

@section('content')

    <h1>Petugas Dashboard</h1>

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

    <h2>Petugas</h2>

    <p>
        Anda memiliki akses sebagai petugas
        untuk menangani laporan panic button.
    </p>

@endsection