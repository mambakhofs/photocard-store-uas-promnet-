@extends('layout.admin')
 
@section('title', 'Data Grup')
@section('subtitle', 'Grup yang mengelompokkan buku perpustakaan')
 
@section('content')
  @include('admin._alert')
 
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.grup.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Grup
    </a>
  </div>
 
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Grup</th>
            <th>Jumlah Card</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($grup as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_grup }}</td>
              <td>{{ $item->card_count }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.grup.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.grup.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Grup ini punya {{ $item->card_count }} card. Semua cardnya ikut terhapus. Lanjutkan?')">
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
              <td colspan="4" class="text-center">Belum ada kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
