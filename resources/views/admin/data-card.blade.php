
@extends('layout.admin')

@section('title', 'Data Card')
@section('subtitle', 'Data-data photocard yang tersedia di katalog')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="{{ route('admin.card.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
            class="form-control" placeholder="Cari nama card...">
        <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
        </button>
    </form>
    
    <a href="{{ route('admin.card.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Card
    </a>
    </div>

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
                        <th>Supplier</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($card as $item)
                        <tr>
                            <td>{{ $card->firstItem() + $loop->index }}</td>
                            <td>{{ $item->code }}</td>
                            <td class="table-product-name">{{ $item->nama_member }}</td>
                            <td>{{ $item->grup->nama_grup ?? '-' }}</td>
                            <td>{{ $item->album_era }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>{{ $item->supplier ?: '-' }}</td>
                            <td>
                                @if ($item->stok > 0)
                                    <span class="badge-table success">Tersedia</span>
                                @else
                                    <span class="badge-table failed">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.card.show', $item) }}"
                                       class="btn-custom btn-custom-primary btn-custom-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>

                                    <a href="{{ route('admin.card.edit', $item) }}"
                                       class="btn-custom btn-custom-warning btn-custom-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.card.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus card ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-custom btn-custom-danger btn-custom-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada data card.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
         <div class="mt-3 d-flex justify-content-center">
            {{ $card->links() }}
            </div>
        </div>   
    </div>
@endsection
