@extends('layouts.app')

@section('title')
Detail Monitor
@endsection

@section('head')
<link href="http://103.255.15.227/lifemedia_logo.png?v=1753515070" rel="icon" type="image/png"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/detail-perumahan.css') }}">
@endsection

@section('content')
<div class="container">
<h1 id="title">Detail Monitor</h1>
<div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0;">
<!-- Kolom kiri -->
<div style="flex:1; text-align:left;">
<a class="btn-back" href="/rekap" style="display:inline;">← Kembali ke Rekap</a>
</div>
<!-- Kolom tengah -->
<div style="flex:1; text-align:center;">
<button id="clearAllBtn" style="background-color:#e74c3c; padding:10px 20px; border-radius:8px; color:#fff; font-weight:600; border:none; cursor:pointer;">
          🗑️ Hapus Semua Monitor
        </button>
</div>
<!-- Kolom kanan (kosong) -->
<div style="flex:1;"></div>
</div>
</div>
<table id="monitorTable">
<thead>
<tr>
<th>Nama</th>
<th>No Rumah</th>
<th>Pesan</th>
<th>Prioritas</th>
<th>Status</th>
<th>Waktu</th>
<th>Lokasi</th>
</tr>
</thead>
<tbody></tbody>
</table>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/firebase-config.js') }}"></script>
<script src="{{ asset("assets/js/detail-perumahan.js") }}" type="module"></script>
@endsection
