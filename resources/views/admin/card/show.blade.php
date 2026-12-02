@extends('layout.admin')

@section('title', 'Detail Card')
@section('subtitle', 'Informasi lengkap satu card')

@section('content')
    <div class="text-start">
        <h4 class="mb-3">{{ $card->nama_member }}</h4>
 
    <img src="{{ $card->gambar_url }}" alt="Gambar {{ $card->nama_member }}"
        class="img-thumbnail mb-3" style="max-height: 220px;">

        <table class="table table-borderless" style="max-width: 560px;">
            <tr>
                <th style="width: 160px;">Code</th>
                <td>{{ $card->code }}</td>
            </tr>
            <tr>
                <th>Nama Member</th>
                <td>{{ $card->nama_member }}</td>
            </tr>
            <tr>
                <th>Grup</th>
                <td>{{ $card->grup->nama_grup ?? '-' }}</td>
            </tr>
            <tr>
                <th>Album / Era</th>
                <td>{{ $card->album_era }}</td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp {{ number_format($card->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>{{ $card->stok }}</td>
            </tr>
             <tr>
                <th>Supplier</th>
                <td>{{ $card->supplier ?: '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if ($card->stok > 0)
                        <span class="badge-table success">Tersedia</span>
                    @else
                        <span class="badge-table failed">Habis</span>
                    @endif
                </td>
            </tr>
        </table>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.card.edit', $card) }}"
               class="btn-custom btn-custom-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="{{ route('admin.card.index') }}"
               class="btn-custom btn-custom-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection
