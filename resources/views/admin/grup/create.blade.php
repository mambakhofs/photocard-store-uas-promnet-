@extends('layout.admin')
 
@section('title', 'Tambah Grup')
@section('subtitle', 'Tambahkan Grup card baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.grup.store') }}" method="POST">
      @csrf
 
      @include('admin.grup._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.grup.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection
