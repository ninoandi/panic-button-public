@extends('layouts.app')

@section('title')
Statistik Panic Button
@endsection

@section('head')
<link href="http://103.255.15.227/lifemedia_logo.png?v=1753515070" rel="icon" type="image/png"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/detail-grafik.css') }}">
@endsection

@section('content')
<a class="back-button" href="/stats.html">← Kembali</a>
<div id="loadingOverlay">
<div class="spinner"></div>
<div>Sedang mengambil data...</div>
</div>
<h1>Statistik <span style="color: rgba(253, 66, 66, 0.894);">Panic Button</span></h1>
<div class="chart-grid">
<div class="chart-container">
<div class="chart-title">Prioritas Peringatan</div>
<canvas id="barChart"></canvas>
<small style="display: block; text-align: center; color: #777; margin-top: 10px; font-style: italic;">
      * Klik grafik untuk melihat detail pengguna
    </small>
</div>
<div class="chart-container" style="position: relative;">
<div class="chart-title">Status Peringatan</div>
<button id="lihatPerbandinganBtn" style="position: absolute; top: 20px; right: 30px; background: var(--info); color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer;">
      Lihat Perbandingan
    </button>
<canvas id="pieChart"></canvas>
<small style="display: block; text-align: center; color: #777; margin-top: 15px; font-style: italic;">
      * Klik grafik untuk melihat detail pengguna
    </small>
</div>
<div class="chart-container chart-users">
<div class="chart-title">Ranking Jumlah Tekan Tombol per Pengguna</div>
<canvas id="rankingChart"></canvas>
<small style="display: block; text-align: center; color: #777; margin-top: 10px; font-style: italic;">
      * Klik grafik untuk melihat detail pengguna
    </small>
</div>
<!-- Firebase & Chart Rendering -->


<div class="modal-overlay" id="customModal">
<div class="modal">
<button class="modal-close" onclick="closeModal()">×</button>
<h2 id="modalTitle">Judul</h2>
<p id="modalContent">Isi konten akan dimuat di sini...</p>
</div>
</div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/firebase-config.js') }}"></script>
<script src="{{ asset("assets/js/detail-grafik.js") }}" type="module"></script>
<script src="{{ asset("assets/js/detail-grafik-modal.js") }}"></script>
@endsection
