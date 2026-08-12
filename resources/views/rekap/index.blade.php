@extends('layouts.app')

@section('title')
Daftar Perumahan
@endsection

@section('head')
<link href="http://103.255.15.227/lifemedia_logo.png?v=1753515070" rel="icon" type="image/png"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/rekap.css') }}">
@endsection

@section('content')
<!-- Tombol Kembali di Pojok Kiri Atas -->
<a class="back-button" href="/">← Kembali</a>
<header>
<h1>Daftar Perumahan</h1>
<div class="summary" style="font-size: 20px;">Total: <span id="totalCount">0</span></div>
</header>
<div class="controls">
<div class="search-container">
<input class="search-input" id="searchInput" placeholder="Cari perumahan, kontak, lokasi..." type="text"/>
</div>
<button class="btn btn-add" onclick="openAddModal()" style="padding: 13px; font-size:15px;">+ Tambah Perumahan</button>
</div>
<table>
<thead>
<tr>
<th>No</th>
<th>Nama Perumahan</th>
<th>Kontak</th>
<th>Lokasi</th>
<th>Aksi</th>
<th>Detail</th> <!-- Kolom baru untuk Detail -->
</tr>
</thead>
<tbody id="perumahanTableBody">
<tr><td colspan="6">Memuat data...</td></tr>
</tbody>
</table>
<div class="card-container" style="display:none;"></div>
<div class="pagination">
<div class="pagination-info" id="paginationInfo"></div>
<div class="pagination-controls">
<button class="btn" id="prevBtn">Sebelumnya</button>
<button class="btn" id="nextBtn">Berikutnya</button>
</div>
</div>
<!-- Script dengan modifikasi -->
@endsection

@section('scripts')
<script src="{{ asset('assets/js/firebase-config.js') }}"></script>
<script src="{{ asset("assets/js/rekap.js") }}" type="module"></script>
@endsection
