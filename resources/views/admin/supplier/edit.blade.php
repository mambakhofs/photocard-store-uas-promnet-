@extends('layout.admin')
 
@section('title', 'Ubah Supplier')
@section('subtitle', 'Perbarui nama supplier yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.supplier.update', $supplier) }}" method="POST">
      @csrf
      @method('PUT')
 
      @include('admin.supplier._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.supplier.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection
