@extends('layouts.app')

@section('title')
Daftar Pengguna
@endsection

@section('head')
<link href="http://103.255.15.227/lifemedia_logo.png?v=1753515070" rel="icon" type="image/png"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/user.css') }}">
@endsection

@section('content')
<div class="header-bar">
<a class="back-btn" href="/">← Dashboard</a>
<h2>Daftar Pengguna</h2>
<div class="action-btns">
<button class="add-user-btn" id="openAddUserModal">Tambah User</button>
</div>
</div>
<div class="filters">
<div class="custom-select-wrapper">
<select id="perumahanFilter">
<option value="">Semua Perumahan</option>
</select>
</div>
<div class="custom-select-wrapper">
<select id="roleFilter">
<option value="">Semua Role</option>
<option value="user">User</option>
<option value="admin">Admin/Satpam</option>
</select>
</div>
<input id="searchInput" placeholder="Cari nama atau nomor rumah..." type="text"/>
</div>
<!-- Container Kartu -->
<div class="card-container" id="cardContainer">
<!-- Kartu pengguna akan ditambahkan via JavaScript -->
</div>
<!-- Pagination -->
<div id="paginationContainer">
<div id="paginationInfo">Menampilkan 0 - 0 dari 0 data</div>
<div>
<button id="prevPage">Sebelumnya</button>
<button id="nextPage">Berikutnya</button>
</div>
</div>
<!-- Modal Tambah User -->
<div class="modal" id="addUserModal">
<div class="modal-content">
<div class="modal-header">
<h3>Tambah User</h3>
<button class="close-modal" id="closeModal">×</button>
</div>
<div class="modal-body">
<div class="form-group">
<label for="perumahanSelect">Pilih Perumahan</label>
<select id="perumahanSelect" required="">
<option value="">--- Pilih Perumahan ---</option>
<!-- Opsi akan diisi via JS -->
</select>
</div>
<div class="form-group">
<label for="userName">Nama Lengkap</label>
<input id="userName" placeholder="Masukkan nama pengguna" required="" type="text"/>
</div>
<div class="form-group">
<label for="houseNumber">Nomor Rumah</label>
<input id="houseNumber" placeholder="Contoh: A1, B2, 101" required="" type="text"/>
</div>
<div class="form-group">
<label for="password">Password</label>
<input id="password" placeholder="Masukkan password" required="" type="password"/>
</div>
<div class="form-group">
<label>Role</label>
<div class="role-select">
<select id="roleSelect">
<option value="admin">Admin / Satpam</option>
<!-- <option value="user">User</option> -->
<option value="custom">Lainnya (Isi Sendiri)</option>
</select>
<input class="custom-role-input" id="customRoleInput" placeholder="Masukkan role" type="text"/>
</div>
</div>
</div>
<div class="modal-footer">
<button class="btn btn-cancel" id="cancelBtn">Batal</button>
<button class="btn btn-save" id="saveUserBtn">Simpan</button>
</div>
</div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/firebase-config.js') }}"></script>
<script src="{{ asset("assets/js/user.js") }}" type="module"></script>
@endsection
