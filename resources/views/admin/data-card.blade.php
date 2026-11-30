@extends('layout.admin')

@section('title', 'Data Card')
@section('subtitle', 'Data-data photocard yang tersedia di katalog')

@section('content')
    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Member</th>
                        <th>Grup</th>
                        <th>Album / Era</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($card as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->code }}</td>
                            <td class="table-product-name">{{ $item->nama_member }}</td>
                            <td>{{ $item->grup->nama_grup }}</td>
                            <td>{{ $item->album_era }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                @if ($item->stok > 0)
                                    <span class="badge-table success">Tersedia</span>
                                @else
                                    <span class="badge-table failed">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="#" class="btn-custom btn-custom-warning btn-custom-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" class="btn-custom btn-custom-danger btn-custom-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data card.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection