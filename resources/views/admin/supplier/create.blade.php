@extends('layout.admin')
 
@section('title', 'Tambah Suuplier')
@section('subtitle', 'Tambahkan Supplier card baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.supplier.store') }}" method="POST">
      @csrf
 
      @include('admin.supplier._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.supplier.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection
