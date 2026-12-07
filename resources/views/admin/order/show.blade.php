@extends('layout.admin')

@section('title', 'Detail Order')
@section('subtitle', 'Informasi lengkap satu order')

@section('content')
    <div class="text-start">
        <h4 class="mb-3">{{ $order->order_code }}</h4>
 
    <img src="{{ $order->gambar_url }}" alt="Gambar {{ $order->nama_member }}"
        class="img-thumbnail mb-3" style="max-height: 220px;">

        <table class="table table-borderless" style="max-width: 560px;">
            <tr>
                <th style="width: 160px;">Code</th>
                <td>{{ $order->code }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $order->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $order->email }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $order->phone }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $order->alamat }}</td>
            </tr>
            <tr>
                <th>User ID</th>
                <td>{{ $order->user_id }}</td>
            </tr>
            <tr>
                <th>Nama Member</th>
                <td>{{ $order->nama_member }}</td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td>{{ $order->quantity }}</td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp {{ number_format($order->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Gambar</th>
                <td>
                    <img src="{{ $order->image_url }}" alt="Gambar {{ $order->nama_member }}"
                        class="img-thumbnail" style="max-height: 120px;">
                </td>
             <tr>
                <th>Kode Card</th>
                <td>{{ $order->card_code }}</td>
            </tr>
            <tr>
                <th>Payment Status</th>
                <td>{{ $order->payment_status }}</td>
            </tr>
            <tr>
                <th>Delivery Status</th>
                <td>{{ $order->delivery_status }}</td>
            </tr>
        </table>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.order.edit', $order) }}"
               class="btn-custom btn-custom-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="{{ route('admin.order.index') }}"
               class="btn-custom btn-custom-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection
