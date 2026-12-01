@extends('layout.admin')
 
@section('title', 'Ubah Grup')
@section('subtitle', 'Perbarui nama grup yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.grup.update', $grup) }}" method="POST">
      @csrf
      @method('PUT')
 
      @include('admin.grup._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.grup.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection
