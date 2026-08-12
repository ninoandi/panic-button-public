@extends('layouts.app')

@section('title')
Dashboard Panic Button
@endsection

@section('head')
<link href="https://www.w3schools.com/w3css/4/w3.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"/>
<link href="http://103.255.15.227/lifemedia_logo.png?v=1753515070" rel="icon" type="image/png"/>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700&amp;display=swap" rel="stylesheet"/>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
@endsection

@section('content')
<div aria-busy="true" aria-live="assertive" id="loadingOverlay" role="alert">
<div aria-hidden="true" class="spinner"></div>
<div id="loadingText">Sedang memuat dashboard...</div>
</div>
<!-- Header -->
<header>
<div class="header-left">
<button aria-label="Toggle Sidebar" class="sidebar-button" onclick="toggleSidebar()">
<i aria-hidden="true" class="fas fa-bars"></i>
</button>
<img alt="Logo" class="navbar-brand-img" src="http://103.255.15.227/images/lifemedia_logo.png"/>
<h1 class="header-title">Dashboard <span class="highlight">Panic Button</span> <span class="admin-tag">Admin</span></h1>
</div>
</header>
<!-- Sidebar -->
<nav aria-label="Sidebar navigation" class="sidebar" id="sidebar">
<div class="sidebar-header">
<div class="sidebar-title">Panic Button</div>
</div>
<ul class="sidebar-menu">
<br/>
<li><a href="/rekap">Rekap Data</a></li>
<li><a href="/user">User Registrations</a></li>
<li><a href="/stats">Statistik</a></li>
<li><a href="#" id="quick-message">Quick Message</a></li>
<!-- <li><a href="#">Button</a></li> -->
</ul>
</nav>
<div aria-hidden="true" class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()" tabindex="-1"></div>
<!-- Main Content -->
<main class="main-content" id="mainContent">
<a class="card" href="/rekap" style="text-decoration: none;">
<section aria-hidden="true">
<h2 class="card-title" style="color: #000;">
<svg aria-hidden="true" fill="none" focusable="false" height="20" stroke="#006400" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" style="vertical-align: middle; margin-right: 6px;" viewbox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
<rect height="16" rx="2" ry="2" width="18" x="3" y="4"></rect>
<line x1="3" x2="21" y1="10" y2="10"></line>
<line x1="7" x2="7" y1="4" y2="20"></line>
</svg>
          Rekap Data Perumahan
        </h2>
<div class="card-content">
<div class="card-value"></div>
</div>
</section>
</a>
<a class="card" href="/user" style="text-decoration: none;">
<section aria-hidden="true">
<h2 class="card-title" style="color: #000;">
<svg aria-hidden="true" fill="none" focusable="false" height="20" stroke="#006400" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" style="vertical-align: middle; margin-right: 6px;" viewbox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
<circle cx="12" cy="7" r="4"></circle>
<path d="M5.5 21a7.5 7.5 0 0 1 13 0"></path>
</svg>
          User Registrations
        </h2>
<div class="card-content">
<div class="card-value"></div>
</div>
</section>
</a>
<a class="card special-card" href="/stats" style="text-decoration: none;">
<section aria-hidden="true">
<h2 class="card-title" style="color: #000;">Detail Statistik</h2>
<div class="card-content">
<div class="card-value"><i class="fas fa-chart-line"></i> Lihat Grafik</div>
</div>
</section>
</a>
<a class="card-status" id="statusCard" style="text-decoration: none;">
<section>
<h2 class="card-title" style="font-size: 28px;">Status Button</h2>
<div class="card-content">
<div class="card-value" id="statusText">...</div>
</div>
</section>
</a>
<div class="live-box" id="liveAlert" style="grid-column: 1 / -1;">
<div class="live-empty">🚨 Peringatan Darurat Akan Tampil Disini</div>
</div>
</main>
<!-- Sidebar Script -->
@endsection

@section('scripts')
<script src="{{ asset('assets/js/firebase-config.js') }}"></script>
<script src="{{ asset("assets/js/sidebar.js") }}"></script>
<script src="{{ asset("assets/js/dashboard.js") }}" type="module"></script>
<script src="{{ asset("assets/js/quick-messages.js") }}"></script>
@endsection
