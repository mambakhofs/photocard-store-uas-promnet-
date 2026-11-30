@extends ('layout.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')
@section('content')
<div class="row g-4">
<div class="col-sm-6 col-lg-3">
<div class="card card-custom card-hover-shadow h-100">
<div class="card-body d-flex align-items-center justify-content-between">
<div>
<h6 class="card-title">Total Photocard</h6>
<h3 class="card-value">{{ $totalCard }}</h3>
</div>
<i class="bi bi-card card-icon text-primary"></i>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card card-custom card-hover-shadow h-100">
<div class="card-body d-flex align-items-center justify-content-between">
<div>
<h6 class="card-title">Photocard Tersedia</h6>
<h3 class="card-value">{{ $cardTersedia }}</h3>
</div>
<i class="bi bi-check-circle card-icon text-success"></i>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card card-custom card-hover-shadow h-100">
<div class="card-body d-flex align-items-center justify-content-between">
<div>
<h6 class="card-title">Photocard Habis</h6>
<h3 class="card-value">{{ $cardHabis }}</h3>
</div>
<i class="bi bi-x-circle card-icon text-danger"></i>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card card-custom card-hover-shadow h-100">
<div class="card-body d-flex align-items-center justify-content-between">
<div>
<h6 class="card-title">Penjualan Hari Ini</h6>
<h3 class="card-value">{{ $totalGrup }}</h3>
</div>
<i class="bi bi-clock-history card-icon text-warning"></i>
</div>
</div>
</div>
</div>
@endsection