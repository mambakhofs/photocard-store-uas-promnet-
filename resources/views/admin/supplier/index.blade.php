@extends('layout.admin')
 
@section('title', 'Data Supplier')
@section('subtitle', 'Supplier yang dikelompokkan')
 
@section('content')
  @include('admin._alert')

 <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <form action="{{ route('admin.supplier.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
            class="form-control" placeholder="Cari nama supplier...">
        <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
        </button>
    </form> <br>
    <a href="{{ route('admin.supplier.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Supplier
    </a>
  </div>
 
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Supplier</th>
            <th>Email</th>
            <th>Alamat</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($supplier as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_supplier }}</td>
              <td class="table-product-name">{{ $item->email }}</td>
              <td class="table-product-name">{{ $item->alamat }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.supplier.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.supplier.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Hapus Supplier ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada Supplier.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
