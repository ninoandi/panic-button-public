@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

    <h1>Admin Dashboard</h1>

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

    <h2>Administrator</h2>

    <p>
        Anda memiliki akses sebagai administrator
        untuk mengelola sistem Life Media Panic Button.
    </p>

@endsection